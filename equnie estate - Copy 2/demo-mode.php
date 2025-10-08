<?php
// Demo Mode Configuration
// Set this to true to run without database (for Vercel demo)
define('DEMO_MODE', false);

// Mock data for demo mode
function getDemoHorses() {
    return [
        // 1-6: Kathiyawadi (priority)
        [ 'id' => 1, 'name' => 'Rajveer', 'breed' => 'Kathiyawadi', 'age' => 6, 'gender' => 'stallion', 'price' => 18000, 'location' => 'Gujarat, India', 'description' => 'Pure Kathiyawadi stallion with proud head carriage.', 'image' => 'horse_photo.jpg', 'height' => 15.2, 'featured' => 1 ],
        [ 'id' => 2, 'name' => 'Meghraj', 'breed' => 'Kathiyawadi', 'age' => 7, 'gender' => 'gelding', 'price' => 14000, 'location' => 'Gujarat, India', 'description' => 'Smooth gait, excellent temperament.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ],
        [ 'id' => 3, 'name' => 'Janki', 'breed' => 'Kathiyawadi', 'age' => 5, 'gender' => 'mare', 'price' => 16500, 'location' => 'Ahmedabad, India', 'description' => 'Elegant mare with classic inward-curving ears.', 'image' => 'horse_photo.jpg', 'height' => 14.9 ],
        [ 'id' => 4, 'name' => 'Surya', 'breed' => 'Kathiyawadi', 'age' => 9, 'gender' => 'gelding', 'price' => 12000, 'location' => 'Rajkot, India', 'description' => 'Enduring trail companion, responsive and sure-footed.', 'image' => 'horse_photo.jpg', 'height' => 15.1 ],
        [ 'id' => 5, 'name' => 'Heer', 'breed' => 'Kathiyawadi', 'age' => 4, 'gender' => 'mare', 'price' => 17000, 'location' => 'Surat, India', 'description' => 'Young mare, promising movement, kind nature.', 'image' => 'horse_photo.jpg', 'height' => 14.8 ],
        [ 'id' => 6, 'name' => 'Tej', 'breed' => 'Kathiyawadi', 'age' => 8, 'gender' => 'stallion', 'price' => 20000, 'location' => 'Bhavnagar, India', 'description' => 'Powerful frame, expressive face, forward going.', 'image' => 'horse_photo.jpg', 'height' => 15.3, 'featured' => 1 ],

        // 7-10: Marwari (priority)
        [ 'id' => 7, 'name' => 'Sherdil', 'breed' => 'Marwari', 'age' => 7, 'gender' => 'stallion', 'price' => 22000, 'location' => 'Rajasthan, India', 'description' => 'Iconic scimitar ears, spirited yet trainable.', 'image' => 'horse_photo.jpg', 'height' => 15.3, 'featured' => 1 ],
        [ 'id' => 8, 'name' => 'Dhara', 'breed' => 'Marwari', 'age' => 6, 'gender' => 'mare', 'price' => 16000, 'location' => 'Jaipur, India', 'description' => 'Graceful mare, light on the forehand.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ],
        [ 'id' => 9, 'name' => 'Bhairav', 'breed' => 'Marwari', 'age' => 9, 'gender' => 'gelding', 'price' => 15000, 'location' => 'Jodhpur, India', 'description' => 'Seasoned endurance horse.', 'image' => 'horse_photo.jpg', 'height' => 15.2 ],
        [ 'id' => 10, 'name' => 'Rani', 'breed' => 'Marwari', 'age' => 5, 'gender' => 'mare', 'price' => 17500, 'location' => 'Udaipur, India', 'description' => 'Refined head, floating trot.', 'image' => 'horse_photo.jpg', 'height' => 15.1 ],

        // 11-12: Nukra (white Marwari strain)
        [ 'id' => 11, 'name' => 'Chandni', 'breed' => 'Nukra', 'age' => 6, 'gender' => 'mare', 'price' => 19000, 'location' => 'Ajmer, India', 'description' => 'Striking white coat, pink skin, blue eyes.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ],
        [ 'id' => 12, 'name' => 'Himmat', 'breed' => 'Nukra', 'age' => 8, 'gender' => 'stallion', 'price' => 23000, 'location' => 'Bikaner, India', 'description' => 'Commanding presence, even temperament.', 'image' => 'horse_photo.jpg', 'height' => 15.2 ],

        // 13-14: Kathiyawadi-Marwari Mix
        [ 'id' => 13, 'name' => 'Virat', 'breed' => 'Kathiyawadi-Marwari Mix', 'age' => 7, 'gender' => 'gelding', 'price' => 14500, 'location' => 'Gandhinagar, India', 'description' => 'Balanced conformation from both lines.', 'image' => 'horse_photo.jpg', 'height' => 15.1 ],
        [ 'id' => 14, 'name' => 'Kavya', 'breed' => 'Kathiyawadi-Marwari Mix', 'age' => 5, 'gender' => 'mare', 'price' => 15000, 'location' => 'Vadodara, India', 'description' => 'Forward and comfortable gaits.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ],

        // 15-24: Other requested breeds (ensure total = 24)
        [ 'id' => 15, 'name' => 'Midnight Runner', 'breed' => 'American Standardbred', 'age' => 6, 'gender' => 'gelding', 'price' => 11000, 'location' => 'New Jersey, USA', 'description' => 'Black coat, reliable pacer.', 'image' => 'horse_photo.jpg', 'height' => 15.3 ],
        [ 'id' => 16, 'name' => 'Golden Dapples', 'breed' => 'American Standardbred', 'age' => 5, 'gender' => 'mare', 'price' => 11500, 'location' => 'Pennsylvania, USA', 'description' => 'Palomino dapple, smooth stride.', 'image' => 'horse_photo.jpg', 'height' => 15.2 ],
        [ 'id' => 17, 'name' => 'Silver Tail', 'breed' => 'American Standardbred', 'age' => 7, 'gender' => 'stallion', 'price' => 13000, 'location' => 'Ohio, USA', 'description' => 'Silver tail buckskin, flashy.', 'image' => 'horse_photo.jpg', 'height' => 16.0 ],
        [ 'id' => 18, 'name' => 'Paint Splash', 'breed' => 'American Paint', 'age' => 8, 'gender' => 'gelding', 'price' => 10000, 'location' => 'Texas, USA', 'description' => 'Overo pattern, well broke.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ],
        [ 'id' => 19, 'name' => 'Seville Star', 'breed' => 'Andalusian', 'age' => 9, 'gender' => 'stallion', 'price' => 26000, 'location' => 'Seville, Spain', 'description' => 'Dark bay, expressive piaffe.', 'image' => 'horse_photo.jpg', 'height' => 16.1, 'featured' => 1 ],
        [ 'id' => 20, 'name' => 'Snow Leopard', 'breed' => 'Appaloosa', 'age' => 6, 'gender' => 'mare', 'price' => 12500, 'location' => 'Idaho, USA', 'description' => 'Leopard spotted coat.', 'image' => 'horse_photo.jpg', 'height' => 15.1 ],
        [ 'id' => 21, 'name' => 'Desert Pearl', 'breed' => 'Arabian', 'age' => 7, 'gender' => 'mare', 'price' => 24000, 'location' => 'Riyadh, Saudi Arabia', 'description' => 'Elite Arabian, grey, high tail carriage.', 'image' => 'horse_photo.jpg', 'height' => 15.0, 'featured' => 1 ],
        [ 'id' => 22, 'name' => 'Track Flame', 'breed' => 'Thoroughbred', 'age' => 5, 'gender' => 'gelding', 'price' => 21000, 'location' => 'Kentucky, USA', 'description' => 'Blood bay, athletic and keen.', 'image' => 'horse_photo.jpg', 'height' => 16.2 ],
        [ 'id' => 23, 'name' => 'Royal Dutch', 'breed' => 'Dutch Warmblood', 'age' => 10, 'gender' => 'gelding', 'price' => 32000, 'location' => 'Rotterdam, Netherlands', 'description' => 'Sooty buckskin, show ring ready.', 'image' => 'horse_photo.jpg', 'height' => 17.0, 'featured' => 1 ],
        [ 'id' => 24, 'name' => 'Quarter Gold', 'breed' => 'Quarter Horse', 'age' => 8, 'gender' => 'mare', 'price' => 9000, 'location' => 'Oklahoma, USA', 'description' => 'Versatile ranch mare, gold dun tone.', 'image' => 'horse_photo.jpg', 'height' => 15.0 ]
    ];
}

function getDemoCategories() {
    // Prioritize Kathiyawadi / Marwari at top
    return [
        ['id' => 1, 'name' => 'Kathiyawadi'],
        ['id' => 2, 'name' => 'Marwari'],
        ['id' => 3, 'name' => 'Nukra'],
        ['id' => 4, 'name' => 'Kathiyawadi-Marwari Mix'],
        ['id' => 5, 'name' => 'Arabian'],
        ['id' => 6, 'name' => 'Thoroughbred'],
        ['id' => 7, 'name' => 'Dutch Warmblood'],
        ['id' => 8, 'name' => 'Quarter Horse'],
        ['id' => 9, 'name' => 'American Standardbred'],
        ['id' => 10, 'name' => 'American Paint'],
        ['id' => 11, 'name' => 'Andalusian'],
        ['id' => 12, 'name' => 'Appaloosa'],
        ['id' => 13, 'name' => 'Ardennes'],
        ['id' => 14, 'name' => 'Belgian'],
        ['id' => 15, 'name' => 'Breton'],
        ['id' => 16, 'name' => 'Criollo'],
        ['id' => 17, 'name' => 'Gypsy Cob'],
        ['id' => 18, 'name' => 'Hungarian Halfbred'],
        ['id' => 19, 'name' => 'Kentucky Saddler'],
        ['id' => 20, 'name' => 'Kladruber'],
        ['id' => 21, 'name' => 'Missouri Fox Trotter'],
        ['id' => 22, 'name' => 'Morgan'],
        ['id' => 23, 'name' => 'Mustang'],
        ['id' => 24, 'name' => 'Norfolk Roadster'],
        ['id' => 25, 'name' => 'Nokota'],
        ['id' => 26, 'name' => 'Shire'],
        ['id' => 27, 'name' => 'Suffolk Punch'],
        ['id' => 28, 'name' => 'Tennessee Walker'],
        ['id' => 29, 'name' => 'Turkoman']
    ];
}

// Check if we should use demo mode
function isDemoMode() {
    return DEMO_MODE || !isset($GLOBALS['conn']) || !$GLOBALS['conn'];
}
?> 