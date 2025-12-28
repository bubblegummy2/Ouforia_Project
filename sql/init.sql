CREATE DATABASE IF NOT EXISTS ouforia_db;
USE ouforia_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255), -- Nullable for Google Auth users
    google_id VARCHAR(255) UNIQUE,
    name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Outfits Table
CREATE TABLE IF NOT EXISTS outfits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('Casual', 'Formal', 'Party', 'Sporty') NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    color VARCHAR(50),
    style VARCHAR(100),
    image_url VARCHAR(500),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Favorites Table
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    outfit_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (outfit_id) REFERENCES outfits(id) ON DELETE CASCADE,
    UNIQUE(user_id, outfit_id)
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    outfit_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (outfit_id) REFERENCES outfits(id) ON DELETE CASCADE
);

-- SEED DATA
-- We need 80 outfits: 4 Categories * 20 (10 Male, 10 Female)

-- 1. CASUAL - MALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Relaxed Denim Look', 'Casual', 'Male', 'Blue', 'Denim', 'https://placehold.co/400x600/AEC6CF/white?text=Casual+Male+1', 'Comfortable denim jacket with white tee.'),
('Weekend Chinos', 'Casual', 'Male', 'Beige', 'Minimalist', 'https://placehold.co/400x600/F5F5DC/333?text=Casual+Male+2', 'Beige chinos paired with a navy polo.'),
('Urban Streetwear', 'Casual', 'Male', 'Black', 'Street', 'https://placehold.co/400x600/777777/white?text=Casual+Male+3', 'Oversized hoodie and cargo pants.'),
('Summer Vibes', 'Casual', 'Male', 'White', 'Summer', 'https://placehold.co/400x600/FFB7B2/white?text=Casual+Male+4', 'Linen shirt and shorts.'),
('Coffee Date', 'Casual', 'Male', 'Brown', 'Smart Casual', 'https://placehold.co/400x600/C3B1E1/white?text=Casual+Male+5', 'Brown sweater and jeans.'),
('Daily Basics', 'Casual', 'Male', 'Grey', 'Basic', 'https://placehold.co/400x600/D3D3D3/333?text=Casual+Male+6', 'Grey t-shirt and black jeans.'),
('Layered Look', 'Casual', 'Male', 'Green', 'Layered', 'https://placehold.co/400x600/77DD77/white?text=Casual+Male+7', 'Olive jacket over a hoodie.'),
('Classic Stripes', 'Casual', 'Male', 'Blue', 'Nautical', 'https://placehold.co/400x600/AEC6CF/white?text=Casual+Male+8', 'Striped shirt and shorts.'),
('Monochrome Fit', 'Casual', 'Male', 'Black', 'Monochrome', 'https://placehold.co/400x600/CFCFC4/333?text=Casual+Male+9', 'All black casual attire.'),
('Cozy Cardigan', 'Casual', 'Male', 'Cream', 'Cozy', 'https://placehold.co/400x600/FDFD96/333?text=Casual+Male+10', 'Cream cardigan with relaxed trousers.');

-- 2. CASUAL - FEMALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Floral Sundress', 'Casual', 'Female', 'Pink', 'Boho', 'https://placehold.co/400x600/FFB7B2/white?text=Casual+Fem+1', 'Light pink floral dress for sunny days.'),
('Jeans & Tee', 'Casual', 'Female', 'White', 'Classic', 'https://placehold.co/400x600/F0F0F0/333?text=Casual+Fem+2', 'Classic white tee and blue jeans.'),
('Oversized Sweater', 'Casual', 'Female', 'Beige', 'Comfy', 'https://placehold.co/400x600/F5F5DC/333?text=Casual+Fem+3', 'Oversized beige sweater with leggings.'),
('Denim Skirt Fit', 'Casual', 'Female', 'Blue', 'Chic', 'https://placehold.co/400x600/AEC6CF/white?text=Casual+Fem+4', 'Denim skirt with a crop top.'),
('Pastel Jumpsuit', 'Casual', 'Female', 'Mint', 'Modern', 'https://placehold.co/400x600/77DD77/white?text=Casual+Fem+5', 'Mint green casual jumpsuit.'),
('Midi Skirt Magic', 'Casual', 'Female', 'Lavender', 'Feminine', 'https://placehold.co/400x600/C3B1E1/white?text=Casual+Fem+6', 'Lavender midi skirt with a blouse.'),
('Shorts & Blazer', 'Casual', 'Female', 'Cream', 'Smart', 'https://placehold.co/400x600/FDFD96/333?text=Casual+Fem+7', 'Tailored shorts with a casual blazer.'),
('Knitted Vest', 'Casual', 'Female', 'Brown', 'Preppy', 'https://placehold.co/400x600/CFCFC4/333?text=Casual+Fem+8', 'Knitted vest over a shirt.'),
('T-Shirt Dress', 'Casual', 'Female', 'Grey', 'Relaxed', 'https://placehold.co/400x600/D3D3D3/333?text=Casual+Fem+9', 'Simple grey t-shirt dress.'),
('Wide Leg Pants', 'Casual', 'Female', 'Black', 'Trendy', 'https://placehold.co/400x600/777777/white?text=Casual+Fem+10', 'Wide leg trousers with a fitted top.');

-- 3. FORMAL - MALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Classic Black Suit', 'Formal', 'Male', 'Black', 'Classic', 'https://placehold.co/400x600/333333/white?text=Formal+Male+1', 'Timeless black suit with a white shirt.'),
('Navy Business', 'Formal', 'Male', 'Navy', 'Business', 'https://placehold.co/400x600/000080/white?text=Formal+Male+2', 'Navy blue suit for business meetings.'),
('Grey Tuxedo', 'Formal', 'Male', 'Grey', 'Elegant', 'https://placehold.co/400x600/808080/white?text=Formal+Male+3', 'Grey tuxedo for special events.'),
('Beige Summer Suit', 'Formal', 'Male', 'Beige', 'Summer Formal', 'https://placehold.co/400x600/F5F5DC/333?text=Formal+Male+4', 'Light beige suit for day events.'),
('Charcoal Sharp', 'Formal', 'Male', 'Charcoal', 'Modern', 'https://placehold.co/400x600/36454F/white?text=Formal+Male+5', 'Charcoal suit with a slim fit.'),
('Pinstripe Power', 'Formal', 'Male', 'Black', 'Business', 'https://placehold.co/400x600/000000/white?text=Formal+Male+6', 'Black pinstripe suit.'),
('Velvet Blazer', 'Formal', 'Male', 'Burgundy', 'Creative', 'https://placehold.co/400x600/800020/white?text=Formal+Male+7', 'Burgundy velvet blazer with black trousers.'),
('Double Breasted', 'Formal', 'Male', 'Blue', 'Vintage', 'https://placehold.co/400x600/0000FF/white?text=Formal+Male+8', 'Double breasted blue jacket.'),
('White Tie', 'Formal', 'Male', 'White', 'Gala', 'https://placehold.co/400x600/FFFFFF/333?text=Formal+Male+9', 'Full white tie ensemble.'),
('Smart Waistcoat', 'Formal', 'Male', 'Grey', 'Smart', 'https://placehold.co/400x600/D3D3D3/333?text=Formal+Male+10', 'Waistcoat and trousers combination.');

-- 4. FORMAL - FEMALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Power Suit', 'Formal', 'Female', 'Black', 'Business', 'https://placehold.co/400x600/000000/white?text=Formal+Fem+1', 'Tailored black pantsuit.'),
('Elegant Evening Gown', 'Formal', 'Female', 'Red', 'Gala', 'https://placehold.co/400x600/FF0000/white?text=Formal+Fem+2', 'Long red evening gown.'),
('Pencil Skirt Set', 'Formal', 'Female', 'Navy', 'Office', 'https://placehold.co/400x600/000080/white?text=Formal+Fem+3', 'Navy pencil skirt and blazer.'),
('Silk Blouse', 'Formal', 'Female', 'Cream', 'Soft', 'https://placehold.co/400x600/FFFDD0/333?text=Formal+Fem+4', 'Silk blouse with tailored trousers.'),
('Wrap Dress', 'Formal', 'Female', 'Blue', 'Classic', 'https://placehold.co/400x600/0000FF/white?text=Formal+Fem+5', 'Blue wrap dress suitable for work.'),
('Chic Blazer Dress', 'Formal', 'Female', 'White', 'Modern', 'https://placehold.co/400x600/FFFFFF/333?text=Formal+Fem+6', 'White blazer dress.'),
('Pastel Suit', 'Formal', 'Female', 'Pink', 'Spring', 'https://placehold.co/400x600/FFC0CB/333?text=Formal+Fem+7', 'Pale pink pantsuit.'),
('Maxi Skirt Formal', 'Formal', 'Female', 'Green', 'Elegant', 'https://placehold.co/400x600/008000/white?text=Formal+Fem+8', 'Emerald green maxi skirt and top.'),
('Cocktail Sheath', 'Formal', 'Female', 'Black', 'Cocktail', 'https://placehold.co/400x600/333333/white?text=Formal+Fem+9', 'Little black dress sheath style.'),
('Tweed Set', 'Formal', 'Female', 'Grey', 'Vintage', 'https://placehold.co/400x600/808080/white?text=Formal+Fem+10', 'Grey tweed jacket and skirt.');

-- 5. PARTY - MALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Leather Jacket', 'Party', 'Male', 'Black', 'Rock', 'https://placehold.co/400x600/000000/white?text=Party+Male+1', 'Leather jacket and skinny jeans.'),
('Printed Shirt', 'Party', 'Male', 'Multi', 'Fun', 'https://placehold.co/400x600/FFD700/333?text=Party+Male+2', 'Bold printed shirt for parties.'),
('Bomber Jacket', 'Party', 'Male', 'Green', 'Urban', 'https://placehold.co/400x600/006400/white?text=Party+Male+3', 'Green bomber jacket and jeans.'),
('Sequined Blazer', 'Party', 'Male', 'Silver', 'Glam', 'https://placehold.co/400x600/C0C0C0/333?text=Party+Male+4', 'Silver sequined blazer.'),
('Denim on Denim', 'Party', 'Male', 'Blue', 'Retro', 'https://placehold.co/400x600/0000CD/white?text=Party+Male+5', 'Double denim look.'),
('Neon Vibes', 'Party', 'Male', 'Neon', 'Techno', 'https://placehold.co/400x600/39FF14/333?text=Party+Male+6', 'Neon tee and black pants.'),
('Graphic Hoodie', 'Party', 'Male', 'Red', 'Casual Party', 'https://placehold.co/400x600/FF4500/white?text=Party+Male+7', 'Red graphic hoodie.'),
('Velvet Shirt', 'Party', 'Male', 'Purple', 'Luxe', 'https://placehold.co/400x600/800080/white?text=Party+Male+8', 'Purple velvet button down.'),
('Distressed Jeans', 'Party', 'Male', 'Grey', 'Grunge', 'https://placehold.co/400x600/696969/white?text=Party+Male+9', 'Distressed grey jeans and tee.'),
('Silk Shirt', 'Party', 'Male', 'Black', 'Sleek', 'https://placehold.co/400x600/111111/white?text=Party+Male+10', 'Black silk shirt unbuttoned.');

-- 6. PARTY - FEMALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Glitter Mini Dress', 'Party', 'Female', 'Gold', 'Glam', 'https://placehold.co/400x600/FFD700/333?text=Party+Fem+1', 'Gold glitter mini dress.'),
('Leather Skirt', 'Party', 'Female', 'Black', 'Edgy', 'https://placehold.co/400x600/000000/white?text=Party+Fem+2', 'Black leather skirt and crop top.'),
('Slip Dress', 'Party', 'Female', 'Red', 'Sleek', 'https://placehold.co/400x600/FF0000/white?text=Party+Fem+3', 'Red satin slip dress.'),
('Sequined Top', 'Party', 'Female', 'Silver', 'Disco', 'https://placehold.co/400x600/C0C0C0/333?text=Party+Fem+4', 'Silver sequined top with jeans.'),
('Velvet Bodysuit', 'Party', 'Female', 'Blue', 'Luxe', 'https://placehold.co/400x600/000080/white?text=Party+Fem+5', 'Blue velvet bodysuit.'),
('Fringe Dress', 'Party', 'Female', 'White', 'Boho', 'https://placehold.co/400x600/FFFFFF/333?text=Party+Fem+6', 'White dress with fringe details.'),
('Crop Top & Pants', 'Party', 'Female', 'Pink', 'Trendy', 'https://placehold.co/400x600/FF69B4/white?text=Party+Fem+7', 'Pink crop top and wide leg pants.'),
('Mesh Top', 'Party', 'Female', 'Black', 'Gothic', 'https://placehold.co/400x600/1C1C1C/white?text=Party+Fem+8', 'Black mesh top with bralette.'),
('Animal Print', 'Party', 'Female', 'Brown', 'Wild', 'https://placehold.co/400x600/8B4513/white?text=Party+Fem+9', 'Leopard print dress.'),
('One Shoulder', 'Party', 'Female', 'Purple', 'Elegant', 'https://placehold.co/400x600/800080/white?text=Party+Fem+10', 'Purple one shoulder top.');

-- 7. SPORTY - MALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Running Gear', 'Sporty', 'Male', 'Neon', 'Active', 'https://placehold.co/400x600/CCFF00/333?text=Sporty+Male+1', 'Neon running shirt and shorts.'),
('Tracksuit Set', 'Sporty', 'Male', 'Black', 'Classic', 'https://placehold.co/400x600/000000/white?text=Sporty+Male+2', 'Full black tracksuit.'),
('Basketball Fit', 'Sporty', 'Male', 'Red', 'Court', 'https://placehold.co/400x600/FF0000/white?text=Sporty+Male+3', 'Basketball jersey and shorts.'),
('Gym Hoodie', 'Sporty', 'Male', 'Grey', 'Gym', 'https://placehold.co/400x600/808080/white?text=Sporty+Male+4', 'Sleeveless gym hoodie.'),
('Tennis Whites', 'Sporty', 'Male', 'White', 'Tennis', 'https://placehold.co/400x600/FFFFFF/333?text=Sporty+Male+5', 'White polo and tennis shorts.'),
('Hiking Gear', 'Sporty', 'Male', 'Green', 'Outdoor', 'https://placehold.co/400x600/556B2F/white?text=Sporty+Male+6', 'Cargo shorts and moisture wick tee.'),
('Cycling Kit', 'Sporty', 'Male', 'Blue', 'Cycle', 'https://placehold.co/400x600/0000FF/white?text=Sporty+Male+7', 'Tight cycling jersey and shorts.'),
('Yoga Men', 'Sporty', 'Male', 'Black', 'Yoga', 'https://placehold.co/400x600/111111/white?text=Sporty+Male+8', 'Loose yoga pants and tank.'),
('Soccer Kit', 'Sporty', 'Male', 'Yellow', 'Field', 'https://placehold.co/400x600/FFFF00/333?text=Sporty+Male+9', 'Soccer jersey and shorts.'),
('Compression Fit', 'Sporty', 'Male', 'Navy', 'Training', 'https://placehold.co/400x600/000080/white?text=Sporty+Male+10', 'Compression top and leggings.');

-- 8. SPORTY - FEMALE (10)
INSERT INTO outfits (name, category, gender, color, style, image_url, description) VALUES
('Yoga Set', 'Sporty', 'Female', 'Pink', 'Yoga', 'https://placehold.co/400x600/FFB6C1/333?text=Sporty+Fem+1', 'Matching pink sports bra and leggings.'),
('Tennis Skirt', 'Sporty', 'Female', 'White', 'Court', 'https://placehold.co/400x600/FFFFFF/333?text=Sporty+Fem+2', 'White tennis skirt and polo.'),
('Running Tights', 'Sporty', 'Female', 'Black', 'Run', 'https://placehold.co/400x600/000000/white?text=Sporty+Fem+3', 'Black running tights and jacket.'),
('Crop Hoodie', 'Sporty', 'Female', 'Grey', 'Street', 'https://placehold.co/400x600/D3D3D3/333?text=Sporty+Fem+4', 'Grey crop hoodie and joggers.'),
('Swim Sport', 'Sporty', 'Female', 'Blue', 'Swim', 'https://placehold.co/400x600/0000FF/white?text=Sporty+Fem+5', 'Sporty one-piece swimsuit.'),
('Dance Wear', 'Sporty', 'Female', 'Purple', 'Dance', 'https://placehold.co/400x600/800080/white?text=Sporty+Fem+6', 'Leotard and leg warmers.'),
('Biker Shorts', 'Sporty', 'Female', 'Green', 'Cycle', 'https://placehold.co/400x600/008000/white?text=Sporty+Fem+7', 'Green biker shorts and tee.'),
('Track Jacket', 'Sporty', 'Female', 'Red', 'Retro', 'https://placehold.co/400x600/FF0000/white?text=Sporty+Fem+8', 'Retro red track jacket.'),
('Hiking Active', 'Sporty', 'Female', 'Khaki', 'Outdoor', 'https://placehold.co/400x600/F0E68C/333?text=Sporty+Fem+9', 'Hiking pants and breathable top.'),
('Pilates Fit', 'Sporty', 'Female', 'Teal', 'Pilates', 'https://placehold.co/400x600/008080/white?text=Sporty+Fem+10', 'Teal seamless set.');
