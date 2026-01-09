<?php
// Test Add Plant - Bypass authentication for testing
require_once 'backend/db_fixed.php';

echo "<h2>🌱 Test Add Plant (Bypass Authentication)</h2>";

// Create a test user if none exists
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        echo "<p>No users found. Creating a test user...</p>";
        
        // Create a test user
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, created_at) 
            VALUES (?, ?, ?, NOW())
        ");
        $hashedPassword = password_hash('test123', PASSWORD_DEFAULT);
        $stmt->execute(['Test User', 'test@example.com', $hashedPassword]);
        
        echo "<p>✅ Test user created (email: test@example.com, password: test123)</p>";
    } else {
        echo "<p>✅ Users exist in database</p>";
    }
    
    // Get the first user
    $stmt = $pdo->query("SELECT id, name, email FROM users LIMIT 1");
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>Using user: {$user['name']} (ID: {$user['id']})</p>";
        
        // Set session for this user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        
        echo "<p>✅ Session set for user ID: {$user['id']}</p>";
        
        // Now test adding a plant
        echo "<h3>Testing Plant Addition:</h3>";
        
        $plantName = 'Test Snake Plant';
        $plantType = 'snake_plant';
        $userId = $user['id'];
        
        try {
            // Insert plant
            $stmt = $pdo->prepare("
                INSERT INTO plants (user_id, plant_name, type, photo, created_at)
                VALUES (?, ?, ?, '', NOW())
            ");
            
            $stmt->execute([$userId, $plantName, $plantType]);
            $plantId = $pdo->lastInsertId();
            
            echo "<p>✅ Plant added successfully! Plant ID: $plantId</p>";
            
            // Generate care schedule
            require_once 'backend/notification_service.php';
            
            // Call the generateCareSchedule function directly
            $stmt = $pdo->prepare("
                INSERT INTO care_schedule (plant_id, watering_date, sunlight_date, fertilizer_date)
                VALUES (?, DATE_ADD(CURDATE(), INTERVAL 14 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY))
            ");
            $stmt->execute([$plantId]);
            
            echo "<p>✅ Care schedule created for plant ID: $plantId</p>";
            
            // Test notification
            $notificationService = new NotificationService();
            $result = $notificationService->sendPlantReminder(
                $userId,
                $plantName,
                'Test notification for your new plant!',
                ['web_push']
            );
            
            if ($result) {
                echo "<p>✅ Test notification sent successfully!</p>";
            } else {
                echo "<p>⚠️ Test notification failed</p>";
            }
            
        } catch (Exception $e) {
            echo "<p>❌ Error adding plant: " . $e->getMessage() . "</p>";
        }
        
    } else {
        echo "<p>❌ No users found</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li><a href='public/login.php'>Login with test account</a> (test@example.com / test123)</li>";
echo "<li><a href='public/myplants.php'>View your plants</a></li>";
echo "<li><a href='public/notifications.php'>View notifications</a></li>";
echo "<li><a href='view_emails.php'>View email log</a></li>";
echo "</ol>";

echo "<h3>Test Cron Job:</h3>";
echo "<p>Run this command to test notifications:</p>";
echo "<pre>php backend/cron_reminders_fixed.php</pre>";
?>
