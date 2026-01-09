<?php
// Simple Notification Test - Step by Step
require_once 'backend/db_fixed.php';

echo "<h2>🌱 Plant Care Notifications - Step by Step Test</h2>";

// Step 1: Check if notifications table exists
echo "<h3>Step 1: Database Check</h3>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    $table_exists = $stmt->fetch();
    
    if ($table_exists) {
        echo "✅ Notifications table exists<br>";
    } else {
        echo "❌ Notifications table missing - need to run setup<br>";
        echo "<a href='setup.php'>Run Setup Now</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Step 2: Check if we have any users
echo "<h3>Step 2: User Check</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "Users in database: " . $result['count'] . "<br>";
    
    if ($result['count'] > 0) {
        echo "✅ Users exist<br>";
    } else {
        echo "⚠️ No users found - you need to register first<br>";
        echo "<a href='public/register.php'>Register Now</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Step 3: Check if we have any plants
echo "<h3>Step 3: Plants Check</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM plants");
    $result = $stmt->fetch();
    echo "Plants in database: " . $result['count'] . "<br>";
    
    if ($result['count'] > 0) {
        echo "✅ Plants exist<br>";
    } else {
        echo "⚠️ No plants found - you need to add a plant first<br>";
        echo "<a href='public/addplant.php'>Add Plant Now</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Step 4: Test notification service directly
echo "<h3>Step 4: Notification Service Test</h3>";
try {
    require_once 'backend/notification_service.php';
    $notificationService = new NotificationService();
    echo "✅ Notification service loaded<br>";
    
    // Test with a dummy user
    $result = $notificationService->sendPlantReminder(
        1, // User ID
        'Test Plant',
        'This is a test notification!',
        ['web_push'] // Only test web push for now
    );
    
    if ($result) {
        echo "✅ Test notification sent successfully!<br>";
    } else {
        echo "⚠️ Test notification failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Notification service error: " . $e->getMessage() . "<br>";
}

// Step 5: Check email log
echo "<h3>Step 5: Email Log Check</h3>";
$log_file = __DIR__ . '/email_log.txt';
if (file_exists($log_file)) {
    $content = file_get_contents($log_file);
    if (!empty($content)) {
        echo "✅ Email log exists with content<br>";
        echo "<a href='view_emails.php'>View Email Log</a><br>";
    } else {
        echo "⚠️ Email log exists but is empty<br>";
    }
} else {
    echo "⚠️ No email log found yet<br>";
}

// Step 6: Manual test instructions
echo "<h3>Step 6: Manual Test</h3>";
echo "<p>To test the full system:</p>";
echo "<ol>";
echo "<li><strong>Register a user:</strong> <a href='public/register.php'>Register</a></li>";
echo "<li><strong>Login:</strong> <a href='public/login.php'>Login</a></li>";
echo "<li><strong>Add a plant:</strong> <a href='public/addplant.php'>Add Plant</a></li>";
echo "<li><strong>Set up reminders:</strong> <a href='public/reminders.php'>Reminders</a></li>";
echo "<li><strong>Run cron job:</strong> <code>php backend/cron_reminders_fixed.php</code></li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>🎯 Next Steps:</strong></p>";
echo "<p>1. Make sure you've run <a href='setup.php'>setup.php</a> to create all tables</p>";
echo "<p>2. Register a user account</p>";
echo "<p>3. Add a plant to create care schedules</p>";
echo "<p>4. Test the notification system</p>";
?>
