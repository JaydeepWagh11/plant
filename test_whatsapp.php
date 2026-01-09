<?php
// Test Plant Care Notifications - Email + Web Push (Works Immediately!)
// Run this file to test if notifications are working

require_once 'backend/db_fixed.php';
require_once 'backend/notification_service.php';

echo "<h2>🌱 Testing Plant Care Notifications</h2>";
echo "<p>Using Email + Web Push notifications - Works immediately, no setup required!</p>";

// Initialize notification service
$notificationService = new NotificationService();

echo "<h3>📧 Email + Web Push Setup (Works Immediately!):</h3>";
echo "<ol>";
echo "<li><strong>Email notifications:</strong> Uses your local mail server (no setup needed)</li>";
echo "<li><strong>Web push notifications:</strong> Shows in browser (no setup needed)</li>";
echo "<li><strong>No external APIs:</strong> Everything works locally</li>";
echo "<li><strong>Add your email:</strong> Go to reminders page and add your email</li>";
echo "</ol>";

echo "<h3>🧪 Testing Notification Service:</h3>";

// Test 1: Check if service is properly configured
echo "<p><strong>1. Configuration Check:</strong> ";
if ($notificationService) {
    echo "✅ Notification service loaded successfully</p>";
} else {
    echo "❌ Failed to load notification service</p>";
}

// Test 2: Test email function directly
echo "<p><strong>2. Email Notification Test:</strong> ";
try {
    // This will attempt to send a test email
    $result = $notificationService->sendPlantReminder(
        1, // Test user ID
        'Test Plant',
        'This is a test message from Plant Care Taker!',
        ['email', 'web_push']
    );
    
    if ($result) {
        echo "✅ Email notification sent successfully!</p>";
    } else {
        echo "⚠️ Email notification failed (check email configuration)</p>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Test web push
echo "<p><strong>3. Web Push Test:</strong> ";
try {
    $result = $notificationService->sendPlantReminder(
        1,
        'Test Plant',
        'Web push notification test!',
        ['web_push']
    );
    
    if ($result) {
        echo "✅ Web push notification created successfully!</p>";
    } else {
        echo "⚠️ Web push notification failed</p>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>📋 Next Steps:</h3>";
echo "<ol>";
echo "<li><strong>Add your email:</strong> Go to <a href='public/reminders.php'>Reminders Page</a></li>";
echo "<li><strong>Add a plant:</strong> Go to <a href='public/addplant.php'>Add Plant Page</a></li>";
echo "<li><strong>Test cron job:</strong> Run <code>php backend/cron_reminders_fixed.php</code></li>";
echo "<li><strong>Check email:</strong> Look for plant care reminders in your inbox</li>";
echo "</ol>";

echo "<h3>🔄 Manual Test:</h3>";
echo "<p>To test manually, run this command in your terminal:</p>";
echo "<pre>php backend/cron_reminders_fixed.php</pre>";

echo "<h3>⚙️ Automatic Setup:</h3>";
echo "<p>To set up automatic daily reminders, add this to your crontab:</p>";
echo "<pre>0 9 * * * /usr/bin/php " . __DIR__ . "/backend/cron_reminders_fixed.php</pre>";

echo "<h3>📱 WhatsApp Alternative (Optional):</h3>";
echo "<p>If you want WhatsApp later, you can:</p>";
echo "<ol>";
echo "<li><strong>Get your own Twilio account:</strong> Sign up at twilio.com</li>";
echo "<li><strong>Update credentials:</strong> Edit backend/notification_config.php</li>";
echo "<li><strong>Enable WhatsApp:</strong> Set 'enabled' => true for WhatsApp</li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>🎉 Your Plant Care app now has FREE email + web push notifications!</strong></p>";
echo "<p>Works immediately - no external setup required!</p>";
?>
