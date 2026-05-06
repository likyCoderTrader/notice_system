# Village Notice System

A web-based application designed to improve communication between village leaders and residents.

## Features

- Admin (Village Leader) can post, edit, and delete notices
- Residents can fast register and login to view notices
- All registered residents can view notices
- System stores all notices for future reference
- Simple and intuitive interface
- Responsive design

## User Roles

1. **Admin** - Village leader who can post, edit, and delete notices
2. **Resident (User)** - Villagers who can register, login, and view notices

## Default Login Credentials

- Username: admin
- Password: admin123

## Installation

1. Extract the files to your web server directory
2. Run `install.php` to initialize the data files
3. Access the system through `login.php`
4. Register as a new resident or login with admin credentials

## Usage

1. Navigate to `login.php`
2. New residents: Click "Register here" to create an account
3. Registered users: Login with your username and password
4. Admins can post, edit, and delete notices from the admin panel
5. Residents can view all posted notices on their dashboard

## Technology Stack

- PHP 8.5+
- HTML5
- CSS3
- File-based storage (JSON) for simplicity

## Directory Structure

```
notice_system/
├── admin/                 # Admin dashboard and functionality
├── user/                  # User dashboard
├── includes/              # PHP includes (database/storage logic)
├── css/                   # Stylesheets
├── js/                    # JavaScript files
├── data/                  # Storage for notices and users (JSON files)
├── uploads/               # For file uploads (not implemented yet)
├── install.php            # Installation script
├── register.php           # Resident registration page
├── login.php              # Login page
├── logout.php             # Logout functionality
└── README.md              # This file
```

## Future Enhancements

- Email notifications for new notices
- SMS integration
- Notice categorization
- Search functionality
- User profiles
- Notice expiration dates