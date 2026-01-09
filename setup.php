<?php
// Plant Care Taker - Setup Script
// This script creates the database and necessary directories

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server (without database)
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Plant Care Taker - Setup</h2>";
    echo "<p>Setting up database and directories...</p>";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS plantcare");
    $pdo->exec("USE plantcare");
    
    echo "<p>✓ Database 'plantcare' created/verified</p>";
    
    // Drop existing tables if they exist (to ensure clean setup)
    $pdo->exec("DROP TABLE IF EXISTS reminders");
    $pdo->exec("DROP TABLE IF EXISTS care_schedule");
    $pdo->exec("DROP TABLE IF EXISTS plants");
    $pdo->exec("DROP TABLE IF EXISTS plant_types");
    $pdo->exec("DROP TABLE IF EXISTS diseases");
    $pdo->exec("DROP TABLE IF EXISTS users");
    
    echo "<p>✓ Existing tables cleaned up</p>";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(20),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✓ Users table created</p>";
    
    // Create plants table
    $pdo->exec("
        CREATE TABLE plants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            plant_name VARCHAR(100) NOT NULL,
            type VARCHAR(100) NOT NULL,
            photo VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    echo "<p>✓ Plants table created</p>";
    
    // Create care_schedule table
    $pdo->exec("
        CREATE TABLE care_schedule (
            id INT AUTO_INCREMENT PRIMARY KEY,
            plant_id INT NOT NULL,
            watering_date DATE NOT NULL,
            sunlight_date DATE NOT NULL,
            fertilizer_date DATE NOT NULL,
            notes TEXT,
            FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
        )
    ");
    echo "<p>✓ Care schedule table created</p>";
    
    // Create reminders table
    $pdo->exec("
        CREATE TABLE reminders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            plant_id INT NOT NULL,
            message TEXT NOT NULL,
            reminder_date DATETIME NOT NULL,
            sent_status BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
        )
    ");
    echo "<p>✓ Reminders table created</p>";
    
    // Create plant_types table
    $pdo->exec("
        CREATE TABLE plant_types (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            care_tips TEXT NOT NULL,
            image VARCHAR(255)
        )
    ");
    echo "<p>✓ Plant types table created</p>";
    
    // Create diseases table
    $pdo->exec("
        CREATE TABLE diseases (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            symptoms TEXT NOT NULL,
            treatment TEXT NOT NULL,
            prevention TEXT NOT NULL,
            affected_plants TEXT NOT NULL,
            severity ENUM('Low', 'Medium', 'High', 'Critical') NOT NULL,
            recommended_remedies TEXT,
            recommended_fertilizers TEXT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✓ Diseases table created</p>";
    
    // Create notifications table for web push notifications
    $pdo->exec("
        CREATE TABLE notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            message TEXT NOT NULL,
            type VARCHAR(50) DEFAULT 'plant_reminder',
            read_status BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    echo "<p>✓ Notifications table created</p>";
    
    // Insert sample plant types
    $plantTypes = [
        ['Snake Plant', 'The Snake Plant is one of the most tolerant houseplants you can find.', 'Water every 2-3 weeks, tolerates low light but prefers indirect bright light.', 'snake_plant.jpg'],
        ['Pothos', 'Pothos is a popular houseplant known for its trailing vines and heart-shaped leaves.', 'Water when soil is dry, thrives in medium to low indirect light.', 'pothos.jpg'],
        ['Peace Lily', 'Peace Lily is an elegant plant with white flowers and dark green leaves.', 'Keep soil moist but not soggy, prefers low to medium indirect light.', 'peace_lily.jpg'],
        ['Aloe Vera', 'Aloe Vera is a succulent plant known for its medicinal properties.', 'Water thoroughly but infrequently, needs bright indirect light.', 'aloe_vera.jpg'],
        ['Fiddle Leaf Fig', 'Fiddle Leaf Fig is a popular tree-like houseplant with large leaves.', 'Water when top inch of soil is dry, needs bright indirect light.', 'fiddle_leaf_fig.jpg'],
        ['Spider Plant', 'Spider Plant is easy to grow and produces baby plants on long stems.', 'Water when soil is dry, thrives in bright indirect light.', 'spider_plant.jpg'],
        ['ZZ Plant', 'ZZ Plant is extremely low maintenance and drought tolerant.', 'Water when completely dry, tolerates low light conditions.', 'zz_plant.jpg'],
        ['Monstera', 'Monstera is famous for its split leaves and tropical appearance.', 'Water when top 2-3 inches of soil are dry, prefers bright indirect light.', 'monstera.jpg']
    ];
    
    // Check if plant types already exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM plant_types");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $stmt = $pdo->prepare("INSERT INTO plant_types (name, description, care_tips, image) VALUES (?, ?, ?, ?)");
        foreach ($plantTypes as $type) {
            $stmt->execute($type);
        }
        echo "<p>✓ Sample plant types inserted</p>";
    } else {
        echo "<p>✓ Plant types already exist (skipped insertion)</p>";
    }
    
    // Insert sample diseases
    $diseases = [
        ['Leaf Spot', 'Dark spots on leaves caused by fungal or bacterial infection', 'Dark brown or black spots on leaves, yellowing around spots', 'Remove affected leaves, apply fungicide, improve air circulation', 'Avoid overhead watering, ensure good drainage, proper spacing', 'Most houseplants, especially those with dense foliage', 'Medium', 'Fungicide spray, Copper-based treatments, Neem oil', 'Balanced NPK fertilizer, Calcium supplement'],
        ['Powdery Mildew', 'White powdery coating on leaves and stems', 'White powdery substance on leaves, stunted growth, leaf curling', 'Apply fungicide, increase air circulation, remove affected parts', 'Good air circulation, avoid overcrowding, proper watering', 'Roses, cucumbers, squash, many houseplants', 'Medium', 'Neem oil spray, Baking soda solution, Sulfur-based fungicide', 'Potassium-rich fertilizer, Silica supplement'],
        ['Aphids', 'Small soft-bodied insects that suck plant sap', 'Sticky honeydew, curled leaves, stunted growth, visible insects', 'Spray with insecticidal soap, introduce beneficial insects', 'Regular inspection, companion planting, healthy soil', 'Most plants, especially new growth', 'Low', 'Insecticidal soap, Neem oil, Ladybugs, Beneficial nematodes', 'Nitrogen-rich fertilizer, Iron supplement'],
        ['Root Rot', 'Fungal infection of plant roots due to overwatering', 'Wilting, yellowing leaves, mushy roots, foul odor', 'Repot with fresh soil, trim affected roots, reduce watering', 'Proper drainage, avoid overwatering, use well-draining soil', 'Most plants, especially those in containers', 'High', 'Fungicide drench, Root stimulator, Beneficial fungi', 'Root stimulator, Mycorrhizal fungi'],
        ['Spider Mites', 'Tiny arachnids that feed on plant sap', 'Fine webbing, stippling on leaves, yellowing, leaf drop', 'Increase humidity, spray with miticide, remove affected leaves', 'Regular misting, adequate humidity, clean leaves', 'Most houseplants, especially in dry conditions', 'Medium', 'Miticide spray, Neem oil, Predatory mites', 'Silica supplement, Balanced fertilizer'],
        ['Mealybugs', 'Small white cottony insects that feed on plant sap', 'White cottony masses on stems and leaves, sticky honeydew', 'Remove with cotton swab, spray with insecticidal soap', 'Regular inspection, quarantine new plants, clean environment', 'Most houseplants, especially succulents', 'Low', 'Insecticidal soap, Neem oil, Rubbing alcohol, Beneficial insects', 'Balanced fertilizer, Calcium supplement'],
        ['Scale Insects', 'Small hard-shelled insects that attach to plant stems', 'Brown or white bumps on stems, sticky honeydew, yellowing', 'Scrape off manually, apply horticultural oil', 'Regular inspection, good air circulation, healthy plants', 'Most houseplants, especially woody plants', 'Medium', 'Horticultural oil, Insecticidal soap, Beneficial insects', 'Balanced fertilizer, Potassium supplement'],
        ['Bacterial Blight', 'Bacterial infection causing leaf spots and wilting', 'Water-soaked spots, wilting, yellowing, plant death', 'Remove affected parts, apply copper-based bactericide', 'Avoid overhead watering, good air circulation, clean tools', 'Many vegetables and houseplants', 'High', 'Copper-based bactericide, Remove affected tissue', 'Balanced NPK fertilizer, Calcium supplement']
    ];
    
    // Check if diseases already exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM diseases");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $stmt = $pdo->prepare("INSERT INTO diseases (name, description, symptoms, treatment, prevention, affected_plants, severity, recommended_remedies, recommended_fertilizers) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($diseases as $disease) {
            $stmt->execute($disease);
        }
        echo "<p>✓ Sample diseases inserted</p>";
    } else {
        echo "<p>✓ Diseases already exist (skipped insertion)</p>";
    }
    
    // Create uploads directory
    $uploadsDir = __DIR__ . '/uploads';
    if (!file_exists($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
        echo "<p>✓ Uploads directory created</p>";
    } else {
        echo "<p>✓ Uploads directory already exists</p>";
    }
    
    echo "<h3>Setup Complete!</h3>";
    echo "<p>Your Plant Care Taker application is ready to use.</p>";
    echo "<p><a href='public/index.html'>Go to Homepage</a> | <a href='public/register.php'>Register New Account</a></p>";
    
} catch (PDOException $e) {
    echo "<h3>Setup Failed</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in backend/db_fixed.php</p>";
}
?>
