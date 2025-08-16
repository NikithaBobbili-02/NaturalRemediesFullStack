<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS natural_remedies";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db("natural_remedies");

// Create remedies table
$sql = "CREATE TABLE IF NOT EXISTS remedies (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    remedy_name VARCHAR(255) NOT NULL,
    condition_name VARCHAR(255) NOT NULL,
    symptoms TEXT,
    herbs TEXT NOT NULL,
    preparation TEXT NOT NULL,
    dosage TEXT,
    short_description TEXT,
    full_description TEXT,
    contraindications TEXT,
    difficulty_level ENUM('Easy', 'Moderate', 'Advanced') DEFAULT 'Easy',
    preparation_time VARCHAR(50),
    suitable_for VARCHAR(255),
    tags TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'remedies' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    profile_image VARCHAR(255),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create chat_messages table
$sql = "CREATE TABLE IF NOT EXISTS chat_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11),
    message TEXT NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'chat_messages' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert sample remedies data
$remedies = [
    [
        'remedy_name' => 'Echinacea Immune Boost',
        'condition_name' => 'Cold & Flu',
        'symptoms' => 'Sore throat, congestion, cough, fever',
        'herbs' => 'Echinacea, Elderberry, Ginger',
        'preparation' => 'Steep 1 teaspoon of dried echinacea root and 1 teaspoon of dried elderberries in 2 cups of hot water for 15 minutes. Add a slice of fresh ginger. Strain and add honey to taste.',
        'dosage' => '1 cup, 3 times daily at the first sign of illness',
        'short_description' => 'A powerful herbal tea blend to boost immunity and fight off cold and flu symptoms naturally.',
        'full_description' => 'This immune-boosting tea combines the power of echinacea, which stimulates the production of white blood cells, with elderberry\'s antiviral properties and ginger\'s anti-inflammatory effects. Together, these herbs create a potent remedy that can help reduce the duration and severity of cold and flu symptoms. For best results, start taking this remedy at the first sign of illness and continue for 5-7 days.',
        'contraindications' => 'Not recommended for pregnant women or those with autoimmune disorders. Consult a healthcare provider if taking immunosuppressant medications.',
        'difficulty_level' => 'Easy',
        'preparation_time' => '15-20 minutes',
        'suitable_for' => 'adults, teens',
        'tags' => 'immune support, cold, flu, fever, sore throat',
        'image_url' => 'images/remedies/echinacea-tea.jpg'
    ],
    [
        'remedy_name' => 'Lavender Sleep Tincture',
        'condition_name' => 'Insomnia & Sleep Issues',
        'symptoms' => 'Difficulty falling asleep, restlessness, anxiety at bedtime',
        'herbs' => 'Lavender, Chamomile, Passionflower, Valerian Root',
        'preparation' => 'Combine 2 parts dried lavender, 2 parts chamomile flowers, 1 part passionflower, and 1 part valerian root in a glass jar. Cover with vodka or brandy, ensuring herbs are completely submerged. Seal and store in a cool, dark place for 4-6 weeks, shaking daily. Strain and transfer to dropper bottles.',
        'dosage' => '30-40 drops in water or tea, 30 minutes before bedtime',
        'short_description' => 'A calming herbal tincture that promotes relaxation and helps you fall asleep naturally without morning grogginess.',
        'full_description' => 'This sleep tincture combines four powerful relaxing herbs known for their sleep-promoting properties. Lavender calms the nervous system, chamomile reduces anxiety, passionflower quiets an overactive mind, and valerian root acts as a natural sedative. Unlike pharmaceutical sleep aids, this natural remedy helps you fall asleep without causing dependency or morning grogginess. The tincture format allows for quick absorption and potent effects.',
        'contraindications' => 'Avoid if taking sedative medications, antidepressants, or during pregnancy. May cause drowsiness - do not drive or operate machinery after taking.',
        'difficulty_level' => 'Moderate',
        'preparation_time' => '4-6 weeks',
        'suitable_for' => 'adults',
        'tags' => 'sleep, insomnia, relaxation, anxiety, tincture',
        'image_url' => 'images/remedies/lavender-tincture.jpg'
    ],
    [
        'remedy_name' => 'Turmeric Anti-Inflammatory Paste',
        'condition_name' => 'Arthritis & Joint Pain',
        'symptoms' => 'Joint pain, inflammation, stiffness, swelling',
        'herbs' => 'Turmeric, Black Pepper, Ginger, Cinnamon',
        'preparation' => 'Mix 1/2 cup turmeric powder, 1 tablespoon ground black pepper, 1 tablespoon ground ginger, and 1 teaspoon cinnamon in a small saucepan. Add 1 cup water and 1/3 cup coconut oil. Heat on low, stirring constantly until it forms a paste (about 7-10 minutes). Allow to cool and transfer to a glass jar.',
        'dosage' => '1 teaspoon daily, mixed into warm milk or water. Can be taken with honey to improve taste.',
        'short_description' => 'A potent anti-inflammatory paste that helps reduce joint pain and inflammation associated with arthritis.',
        'full_description' => 'This golden paste harnesses the powerful anti-inflammatory properties of turmeric, which contains curcumin - a compound shown to reduce inflammation and pain. Black pepper significantly increases curcumin absorption, while ginger adds additional anti-inflammatory benefits. Cinnamon helps regulate blood sugar and adds a pleasant flavor. The coconut oil increases bioavailability and provides healthy fats that aid absorption. Regular use can help reduce joint pain, decrease inflammation, and improve mobility.',
        'contraindications' => 'May interact with blood thinners and diabetes medications. Not recommended in high doses during pregnancy. Consult a healthcare provider if you have gallbladder issues.',
        'difficulty_level' => 'Easy',
        'preparation_time' => '15 minutes',
        'suitable_for' => 'adults, seniors',
        'tags' => 'inflammation, arthritis, joint pain, turmeric, anti-inflammatory',
        'image_url' => 'images/remedies/turmeric-paste.jpg'
    ],
    [
        'remedy_name' => 'Peppermint Digestive Relief Tea',
        'condition_name' => 'Digestive Issues',
        'symptoms' => 'Bloating, gas, indigestion, nausea, stomach cramps',
        'herbs' => 'Peppermint, Fennel Seeds, Ginger, Chamomile',
        'preparation' => 'Combine 2 teaspoons dried peppermint leaves, 1 teaspoon crushed fennel seeds, 1 teaspoon dried ginger (or thin slice of fresh), and 1 teaspoon chamomile flowers. Steep in 2 cups of hot water for 10 minutes. Strain before drinking.',
        'dosage' => '1 cup after meals or as needed for digestive discomfort',
        'short_description' => 'A soothing herbal tea blend that calms digestive upset and relieves bloating, gas, and indigestion naturally.',
        'full_description' => 'This digestive tea combines four powerful herbs that work together to soothe and support the digestive system. Peppermint relaxes the muscles of the digestive tract and reduces spasms. Fennel seeds reduce gas and bloating while supporting healthy digestion. Ginger calms nausea and stimulates digestive enzymes. Chamomile reduces inflammation and has a calming effect on the entire digestive system. This tea is particularly effective after heavy meals or during periods of digestive discomfort.',
        'contraindications' => 'Peppermint may worsen acid reflux in some individuals. Not recommended for those with gallstones without medical supervision.',
        'difficulty_level' => 'Easy',
        'preparation_time' => '10-15 minutes',
        'suitable_for' => 'adults, teens, seniors',
        'tags' => 'digestion, bloating, gas, indigestion, stomach, nausea',
        'image_url' => 'images/remedies/peppermint-tea.jpg'
    ],
    [
        'remedy_name' => 'Herbal Stress Relief Tonic',
        'condition_name' => 'Anxiety & Stress',
        'symptoms' => 'Anxiety, stress, tension, irritability, racing thoughts',
        'herbs' => 'Ashwagandha, Holy Basil (Tulsi), Lemon Balm, Rhodiola',
        'preparation' => 'Combine 2 tablespoons each of dried ashwagandha root, holy basil leaves, lemon balm, and rhodiola root in a glass jar. Cover with 2 cups of vodka or vegetable glycerin. Seal and store in a cool, dark place for 6-8 weeks, shaking daily. Strain and bottle.',
        'dosage' => '1/2 teaspoon, 2-3 times daily in water or juice',
        'short_description' => 'An adaptogenic herbal tonic that helps the body resist stress and promotes a sense of calm and balance.',
        'full_description' => 'This powerful stress relief tonic combines four adaptogenic herbs that help the body adapt to and resist stress. Ashwagandha reduces cortisol levels and promotes relaxation. Holy Basil (Tulsi) balances stress hormones and supports mental clarity. Lemon Balm calms the nervous system and reduces anxiety. Rhodiola enhances energy and mental performance during stressful periods. Together, these herbs create a synergistic effect that not only reduces the immediate feelings of stress and anxiety but also strengthens the body\'s resilience to stress over time.',
        'contraindications' => 'May interact with thyroid medications, sedatives, and immunosuppressants. Not recommended during pregnancy or for those with autoimmune thyroid conditions.',
        'difficulty_level' => 'Advanced',
        'preparation_time' => '6-8 weeks',
        'suitable_for' => 'adults',
        'tags' => 'stress, anxiety, adaptogens, mental health, relaxation',
        'image_url' => 'images/remedies/stress-tonic.jpg'
    ]
];

// Insert remedies data
foreach ($remedies as $remedy) {
    $sql = "INSERT INTO remedies (
        remedy_name, condition_name, symptoms, herbs, preparation, dosage, 
        short_description, full_description, contraindications, difficulty_level, 
        preparation_time, suitable_for, tags, image_url
    ) VALUES (
        '{$remedy['remedy_name']}', '{$remedy['condition_name']}', '{$remedy['symptoms']}', 
        '{$remedy['herbs']}', '{$remedy['preparation']}', '{$remedy['dosage']}', 
        '{$remedy['short_description']}', '{$remedy['full_description']}', '{$remedy['contraindications']}', 
        '{$remedy['difficulty_level']}', '{$remedy['preparation_time']}', '{$remedy['suitable_for']}', 
        '{$remedy['tags']}', '{$remedy['image_url']}'
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Remedy '{$remedy['remedy_name']}' inserted successfully<br>";
    } else {
        echo "Error inserting remedy: " . $conn->error . "<br>";
    }
}

echo "<br>Database setup completed!";

// Close connection
$conn->close();
?>