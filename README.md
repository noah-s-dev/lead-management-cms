# 🚀 Lead Management CMS

A comprehensive Lead Management System built with PHP and MySQL, designed to help businesses efficiently manage and track their sales leads.

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache/Nginx
- **Security**: CSRF protection, password hashing, session management
- **Architecture**: MVC-like structure with object-oriented programming

## 📋 Project Overview

Lead Management CMS is a web-based application that enables businesses to:
- Track and manage sales leads throughout the sales pipeline
- Organize lead information with detailed contact details
- Monitor lead status and follow-up activities
- Generate reports and analytics on lead performance
- Manage user access and permissions

## ✨ Key Features

### Lead Management
- **Lead Creation**: Add new leads with comprehensive information
- **Lead Tracking**: Monitor lead status (New, Contacted, Qualified, Closed)
- **Follow-up System**: Schedule and track follow-up activities
- **Lead Search**: Find leads by company, name, email, or status
- **Lead Editing**: Update lead information and status

### User Management
- **User Authentication**: Secure login/logout system
- **Profile Management**: Update personal information
- **Role-based Access**: Different permission levels for users

### Dashboard & Analytics
- **Statistics Overview**: Visual representation of lead counts by status
- **Follow-up Reminders**: Today's scheduled follow-ups
- **Recent Leads**: Latest lead additions and updates

### Security Features
- **CSRF Protection**: Prevents cross-site request forgery attacks
- **Password Hashing**: Secure bcrypt password storage
- **Session Management**: Secure user session handling
- **Input Sanitization**: Protection against XSS attacks

## 👥 User Roles

### Admin User
- Full access to all features
- Manage all leads across the system
- Access to system statistics and reports
- User management capabilities

### Regular User
- Create and manage their own leads
- View dashboard with personal statistics
- Update profile information
- Access to lead management tools

## 📁 Project Structure

```
lead-management-cms/
├── assets/
│   └── css/
│       └── style.css          # Main stylesheet
├── config/
│   ├── config.php             # Application configuration
│   └── database.php           # Database connection
├── includes/
│   ├── header.php             # Common header
│   ├── footer.php             # Common footer
│   ├── User.php               # User model class
│   └── Lead.php               # Lead model class
├── pages/
│   ├── login.php              # User authentication
│   ├── register.php           # User registration
│   ├── dashboard.php          # Main dashboard
│   ├── leads.php              # Lead listing
│   ├── add_lead.php          # Create new lead
│   ├── edit_lead.php         # Edit existing lead
│   ├── profile.php            # User profile management
│   └── logout.php             # User logout
├── sql/
│   └── setup.sql              # Database initialization
├── .htaccess                  # Apache configuration
└── index.php                  # Entry point
```

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/MAMP (for local development)

### Installation Steps

1. **Clone/Download the Project**
   ```bash
   # Place the project in your web server directory
   # For XAMPP: C:\xampp\htdocs\lead-management-cms\
   ```

2. **Database Setup**
   - Create a new MySQL database
   - Import the `sql/setup.sql` file
   - Update database credentials in `config/database.php`

3. **Configuration**
   - Modify `config/config.php` if needed
   - Ensure proper file permissions

4. **Access the Application**
   - Navigate to `http://localhost/project_name/` (replace `project_name` with your actual folder name)
   - For example: `http://localhost/lead-management-cms/`
   - Login with default credentials:
     - **Username**: admin
     - **Password**: admin123

### Database Configuration
Edit `config/database.php` with your database details:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lead_management_cms');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

## 📖 Usage

### Getting Started
1. **Login**: Use the provided credentials to access the system
2. **Dashboard**: View overview of leads and statistics
3. **Add Leads**: Use the "Add Lead" feature to create new lead records
4. **Manage Leads**: Edit, update status, and track follow-ups
5. **Profile**: Update your personal information

### Lead Management Workflow
1. **Create Lead**: Add new lead with contact information
2. **Set Status**: Update lead status as you progress through sales cycle
3. **Schedule Follow-ups**: Set reminders for future contact
4. **Track Progress**: Monitor lead movement through pipeline
5. **Close Deal**: Mark successful leads as "Closed"

## 🎯 Intended Use

This Lead Management CMS is designed for:
- **Small to Medium Businesses**: Manage sales leads effectively
- **Sales Teams**: Track and organize prospect information
- **Business Consultants**: Organize client and prospect data
- **Startups**: Build and maintain customer relationship databases
- **Educational Purposes**: Learn PHP/MySQL development practices

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---
