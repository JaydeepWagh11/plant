<?php
// Email Log Viewer - View all sent notifications
// This shows you all the email notifications that would have been sent

$log_file = __DIR__ . '/email_log.txt';

echo "<h2>📧 Plant Care Email Notifications</h2>";
echo "<p>This shows all the email notifications that have been generated.</p>";

if (file_exists($log_file)) {
    $content = file_get_contents($log_file);
    if (!empty($content)) {
        echo "<div style='background: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h3>📬 Email Log:</h3>";
        echo "<pre style='background: white; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
        echo htmlspecialchars($content);
        echo "</pre>";
        echo "</div>";
    } else {
        echo "<p>No emails have been sent yet. Try running the test or adding a plant.</p>";
    }
} else {
    echo "<p>No email log found yet. Try running the test or adding a plant.</p>";
}

echo "<h3>🧪 Test Notifications:</h3>";
echo "<ol>";
echo "<li><a href='test_whatsapp.php'>Run Notification Test</a></li>";
echo "<li><a href='public/addplant.php'>Add a Plant</a></li>";
echo "<li><a href='public/reminders.php'>Set Up Reminders</a></li>";
echo "</ol>";

echo "<h3>🔄 Manual Test:</h3>";
echo "<p>Run this command to test notifications:</p>";
echo "<pre>php backend/cron_reminders_fixed.php</pre>";

echo "<hr>";
echo "<p><strong>💡 Tip:</strong> In a real production environment, these emails would be sent via SMTP to actual email addresses.</p>";
echo "<p><strong>For now:</strong> The system logs all notifications to this file so you can see what would be sent.</p>";
?>
