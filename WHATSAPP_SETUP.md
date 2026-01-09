# 🌱 FREE WhatsApp Notifications Setup Guide

Your Plant Care app now has **FREE WhatsApp notifications** using Twilio Sandbox! No credit card required.

## 🚀 Quick Setup (5 minutes)

### Step 1: Set Up WhatsApp Sandbox
1. **Open WhatsApp** on your phone
2. **Send this message:** `join sandbox-code`
3. **Send to this number:** `+1 415 523 8886`
4. **Wait for confirmation:** You'll get a message saying you're connected to the sandbox

### Step 2: Test the System
1. **Run the test script:**
   ```
   http://localhost/plantcare_with_auth/test_whatsapp.php
   ```

2. **Add your phone number:**
   - Go to: `http://localhost/plantcare_with_auth/public/reminders.php`
   - Enter your WhatsApp number in format: `+919876543210`

3. **Add a plant:**
   - Go to: `http://localhost/plantcare_with_auth/public/addplant.php`
   - Add any plant to create care schedules

### Step 3: Test Notifications
1. **Manual test:**
   ```bash
   php backend/cron_reminders_fixed.php
   ```

2. **Automatic daily reminders:**
   ```bash
   # Add to crontab (runs daily at 9 AM)
   crontab -e
   
   # Add this line:
   0 9 * * * /usr/bin/php /path/to/plantcare_with_auth/backend/cron_reminders_fixed.php
   ```

## 📱 How It Works

### Message Flow:
1. **User adds plant** → Care schedule created
2. **Daily cron job** → Checks for due reminders
3. **WhatsApp message sent** → Via Twilio Sandbox
4. **User receives notification** → On their WhatsApp

### Message Format:
```
🌱 Plant Care Reminder: Time to water your plant for your Snake Plant.
```

## 🔧 Configuration

The system is already configured in `backend/notification_config.php`:

```php
'whatsapp' => [
    'enabled' => true,
    'provider' => 'twilio',
    'twilio' => [
        'account_sid' => 'AC6d64b8597deeb90725d20c160a99c400',
        'auth_token' => 'a2e44c861598081fa4c318b35a740c3e',
        'from_number' => 'whatsapp:+14155238886'
    ]
]
```

## 🆓 Free Features

- ✅ **Unlimited messages** in sandbox
- ✅ **No credit card** required
- ✅ **Real WhatsApp** messages
- ✅ **Multiple notification channels** (WhatsApp, Email, SMS)
- ✅ **Automatic fallbacks** if WhatsApp fails

## 🚨 Important Notes

### Twilio Sandbox Limitations:
- **Only works with sandbox numbers** (the +1 415 523 8886 number)
- **Users must join sandbox** first by sending "join sandbox-code"
- **Perfect for testing** and small-scale use
- **For production**, you'll need a real Twilio account

### Phone Number Format:
- **Always include country code:** `+919876543210`
- **No spaces or dashes:** `+919876543210` ✅
- **Wrong format:** `+91 98765 43210` ❌

## 🧪 Testing

### Test 1: Basic Setup
```bash
php test_whatsapp.php
```

### Test 2: Manual Cron
```bash
php backend/cron_reminders_fixed.php
```

### Test 3: Add Plant and Wait
1. Add a plant
2. Wait for care schedule to be created
3. Check if reminders are generated

## 🔄 Troubleshooting

### Problem: "Failed to send WhatsApp message"
**Solution:**
1. Make sure you joined the sandbox
2. Check phone number format (+919876543210)
3. Verify sandbox connection

### Problem: "No reminders created"
**Solution:**
1. Add a plant first
2. Check if care schedule was created
3. Run cron job manually

### Problem: "Cron job not running"
**Solution:**
1. Check crontab: `crontab -l`
2. Verify file paths
3. Test manual execution first

## 📞 Support

If you need help:
1. **Check the test script:** `test_whatsapp.php`
2. **Verify sandbox setup:** Send "join sandbox-code" to +1 415 523 8886
3. **Test manually:** Run `php backend/cron_reminders_fixed.php`

## 🎉 You're All Set!

Your Plant Care app now sends **FREE WhatsApp notifications**! 

- 🌱 Users get reminded to water their plants
- 📱 Messages sent via WhatsApp
- 🔄 Automatic daily scheduling
- 💰 Completely free to use

Enjoy your automated plant care reminders! 🌿
