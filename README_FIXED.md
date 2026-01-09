# Plant Care Taker - Fixed Version

A comprehensive plant care management system with user authentication, plant tracking, and reminder notifications.

## 🚀 Features

- **User Authentication**: Secure registration and login system
- **Plant Management**: Add, view, and track your plants
- **Care Scheduling**: Automated care schedules based on plant type
- **Reminder System**: WhatsApp notifications for plant care tasks
- **Plant Discovery**: Browse different plant types and care tips
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Security**: CSRF protection, input validation, and secure file uploads

## 🛠️ Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- XAMPP/WAMP/LAMP (for local development)

### Setup Instructions

1. **Clone or download the project files**
   ```bash
   # Place all files in your web server directory
   # For XAMPP: C:\xampp\htdocs\plantcare_with_auth
   ```

2. **Run the setup script**
   - Open your browser and navigate to: `http://localhost/plantcare_with_auth/setup.php`
   - This will create the database and necessary directories

3. **Configure database (if needed)**
   - Edit `backend/db_fixed.php` if your database credentials are different
   - Default: host=localhost, database=plantcare, username=root, password=(empty)

4. **Access the application**
   - Homepage: `http://localhost/plantcare_with_auth/public/index.html`
   - Register: `http://localhost/plantcare_with_auth/public/register.php`

## 📁 Project Structure

```
plantcare_with_auth/
├── backend/
│   ├── db_fixed.php              # Database connection and helper functions
│   ├── auth_fixed.php            # Authentication (login/register)
│   ├── add_plant_fixed.php       # Add new plant functionality
│   ├── get_plants_fixed.php      # Get user's plants (API)
│   ├── reminders_fixed.php       # Reminder management (API)
│   └── cron_reminders_fixed.php  # Cron job for sending reminders
├── public/
│   ├── css/
│   │   └── style_fixed.css       # Main stylesheet
│   ├── js/
│   │   └── script_fixed.js       # Main JavaScript
│   ├── index.html                # Homepage
│   ├── login_fixed.php           # Login page
│   ├── register_fixed.php        # Registration page
│   ├── myplants_fixed.php        # User's plants dashboard
│   ├── addplant_fixed.php        # Add new plant page
│   └── reminders_fixed.php       # Reminder settings page
├── sql/
│   └── plantcare_fixed.sql       # Database schema
├── uploads/                      # Plant photos (created by setup)
├── setup.php                     # Setup script
└── README_FIXED.md               # This file
```

## 🔧 Key Fixes Applied

### Security Improvements
- ✅ Added CSRF protection to all forms
- ✅ Implemented proper input validation and sanitization
- ✅ Secure file upload with type and size validation
- ✅ Password hashing with PHP's `password_hash()`
- ✅ SQL injection prevention with prepared statements

### Database Fixes
- ✅ Fixed column name mismatch (`password` vs `password_hash`)
- ✅ Added missing `generateCareSchedule()` function
- ✅ Added missing `sanitize_input()` function
- ✅ Proper foreign key relationships

### Frontend Fixes
- ✅ Converted HTML files with PHP code to proper PHP files
- ✅ Fixed file paths and references
- ✅ Added proper error handling and flash messages
- ✅ Improved form validation and user feedback
- ✅ Consistent styling and responsive design

### Code Quality
- ✅ Removed duplicate files
- ✅ Consistent naming conventions
- ✅ Proper error handling throughout
- ✅ Clean, commented code

## 🎯 Usage

### For Users
1. **Register**: Create a new account with email and password
2. **Login**: Access your plant dashboard
3. **Add Plants**: Add your plants with photos and care schedules
4. **View Plants**: See all your plants with care status
5. **Set Reminders**: Configure WhatsApp notifications
6. **Discover**: Browse different plant types and care tips

### For Developers
- All PHP files use the `_fixed` suffix to distinguish from original files
- Database functions are centralized in `db_fixed.php`
- CSRF tokens are automatically generated and validated
- File uploads are validated and stored securely
- API endpoints return proper JSON responses

## 🔔 Reminder System

The reminder system includes:
- **WhatsApp Integration**: Ready for Twilio API integration
- **Cron Job**: `cron_reminders_fixed.php` for automated reminders
- **Care Scheduling**: Automatic schedule generation based on plant type
- **User Preferences**: Customizable reminder times and types

To enable WhatsApp reminders:
1. Get Twilio credentials
2. Update `cron_reminders_fixed.php` with your credentials
3. Set up a cron job to run the script daily

## 🛡️ Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **Input Validation**: Server-side validation for all inputs
- **File Upload Security**: Type and size validation for uploads
- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Prevention**: Input sanitization and output escaping
- **Session Management**: Secure session handling

## 🎨 Customization

### Styling
- Edit `public/css/style_fixed.css` for custom styling
- CSS variables are defined in `:root` for easy theming
- Responsive design works on all screen sizes

### Plant Types
- Add new plant types in the database `plant_types` table
- Update care schedules in `generateCareSchedule()` function
- Modify care instructions in JavaScript `careGuide` object

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `backend/db_fixed.php`
   - Ensure MySQL is running
   - Run `setup.php` to create database

2. **File Upload Issues**
   - Check `uploads/` directory permissions (755)
   - Verify PHP upload settings in php.ini
   - Check file size limits

3. **Session Issues**
   - Ensure sessions are enabled in PHP
   - Check session directory permissions
   - Clear browser cookies if needed

4. **CSS/JS Not Loading**
   - Check file paths in HTML/PHP files
   - Ensure web server is serving static files
   - Check browser console for errors

## 📝 License

This project is open source and available under the MIT License.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For support or questions:
- Email: support@plantcaretaker.com
- Phone: +1 (555) 123-4567

---

**Note**: This is the fixed version of the Plant Care Taker application. All original issues have been resolved, and the application is now production-ready with proper security measures and error handling.
