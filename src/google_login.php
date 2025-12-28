<?php
session_start();
require_once 'config/database.php';

// --- KONFIGURASI GOOGLE OAUTH ---
// PENTING: Ganti Client ID dan Secret ini dengan yang kamu dapat dari Google Cloud Console
// Tutorial cara dapatnya ada di instruksi chat.
$client_id = '60779213066-aga5higisp144bi925ktoto0b798m1tj.apps.googleusercontent.com'; 
$client_secret = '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';
$redirect_uri = 'http://teletubbies.com/google_login.php'; 

// Jika kode ini dijalankan di localhost/IP lain, sesuaikan $redirect_uri di atas.
// Pastikan URI ini SAMA PERSIS dengan yang didaftarkan di Google Cloud Console.

// --- STEP 1: Redirect ke Halaman Login Google ---
if (!isset($_GET['code'])) {
    $auth_url = 'https://accounts.google.com/o/oauth2/v2/auth';
    $params = [
        'response_type' => 'code',
        'client_id' => $client_id,
        'redirect_uri' => $redirect_uri,
        'scope' => 'email profile',
        'access_type' => 'online',
        'prompt' => 'select_account' // Supaya user bisa pilih akun tiap kali login
    ];
    header('Location: ' . $auth_url . '?' . http_build_query($params));
    exit;
}

// --- STEP 2: Handle Callback dari Google ---
if (isset($_GET['code'])) {
    // Tukar Authorization Code dengan Access Token
    $token_url = 'https://oauth2.googleapis.com/token';
    $params = [
        'code' => $_GET['code'],
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];

    // Gunakan CURL untuk request POST ke Google
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Bypass SSL verification jika di local environment bermasalah (Not recommended for prod)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $token_data = json_decode($response, true);

    if (!isset($token_data['access_token'])) {
        die('Error fetching token. HTTP Code: ' . $http_code . '. Response: ' . htmlspecialchars($response));
    }

    // --- STEP 3: Ambil Data User (Profile) ---
    $user_info_url = 'https://www.googleapis.com/oauth2/v1/userinfo';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $user_info_url . '?access_token=' . $token_data['access_token']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $user_info = curl_exec($ch);
    curl_close($ch);

    $google_user = json_decode($user_info, true);

    if (!isset($google_user['email'])) {
        die('Error fetching user info: ' . htmlspecialchars($user_info));
    }

    // --- STEP 4: Simpan ke Database & Login ---
    $email = $google_user['email'];
    $name = $google_user['name'];
    $google_id = $google_user['id'];

    try {
        // Cek apakah user dengan email ini sudah ada?
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // User sudah ada -> Update google_id kalau belum ada
            if (empty($user['google_id'])) {
                $stmt = $conn->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                $stmt->execute([$google_id, $user['id']]);
            }
            // Set Session Login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
        } else {
            // User belum ada -> Register baru
            $stmt = $conn->prepare("INSERT INTO users (name, email, google_id) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $google_id]);
            
            $_SESSION['user_id'] = $conn->lastInsertId();
            $_SESSION['user_name'] = $name;
        }

        // Redirect ke halaman Profile
        header("Location: /profile.php");
        exit;

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>