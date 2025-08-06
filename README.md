# 📻 K5 News Radio 88.7 FM - Official Website

[![Version](https://img.shields.io/badge/version-2.0-blue.svg)](https://github.com/yourusername/k5-news-radio)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

> A comprehensive digital platform for radio stations and news broadcasting

## 🎯 Overview

The official website for **K5 News Radio 88.7 FM Olongapo** - a modern web application providing real-time news updates, live streaming capabilities, and a complete content management system for radio stations and broadcasting platforms.

### 🔰 What is this project?
This is a **full-stack radio station website** built with PHP and MySQL that provides:
- 📰 Dynamic news article publishing and management
- 🎵 Live audio streaming integration
- 📊 Comprehensive admin dashboard for content management
- 💰 Advertisement system with click tracking analytics
- 📅 Interactive program scheduling system
- 👥 Staff and member management
- 📈 Analytics and reporting features

**Perfect for:** Radio stations, news websites, community broadcasting platforms, or media organizations.

## ✨ Key Features

### 🌐 Frontend Experience
- **📱 Responsive Design** - Fully responsive layout optimized for all devices
- **🎵 Live Audio Streaming** - Real-time radio stream integration
- **📰 Dynamic News System** - Articles with tagging, categorization, and search
- **🌤️ Weather Integration** - Local weather updates and forecasts
- **📅 Program Schedule** - Interactive program guide and scheduling
- **💰 Advertisement System** - Smart ad placement with click tracking analytics
- **🔗 Social Media Integration** - Seamless social sharing and engagement
- **⚡ Fast Loading** - Optimized performance and caching

### 🛠️ Admin Dashboard
- **📊 Content Management** - Complete CRUD operations for all content types
- **📈 Analytics & Reporting** - Detailed statistics and performance metrics
- **👥 User Management** - Role-based access control and member management
- **🖼️ Media Library** - Advanced file upload and media management
- **⚙️ System Configuration** - Comprehensive settings and customization options
- **🔐 Security Features** - Authentication, authorization, and session management

## 📁 Project Architecture

### 🔧 Core Application Files
```
├── index.php              # Homepage and main entry point
├── article.php            # Individual article display page
├── all-articles.php       # Article listing with filters and pagination
├── track_ad_click.php     # Advertisement analytics endpoint
└── for_exporting.sql      # Database schema and sample data
```

### 📂 Directory Structure

#### 🏗️ `/admin/` - Administration Panel
```
admin/
├── articles/              # Article management module
│   ├── create.php        # Article creation interface
│   ├── edit.php          # Article editing interface
│   ├── delete.php        # Article deletion handler
│   └── archive.php       # Article archiving system
├── includes/              # Admin-specific includes
│   ├── admin_header.php  # Admin panel header
│   └── admin_footer.php  # Admin panel footer
├── css/                   # Admin stylesheets
├── js/                    # Admin JavaScript modules
├── tabs/                  # Settings tab components
├── program_schedule/      # Schedule management
├── live_updates/          # Live content management
└── tags/                  # Tag management system
```

#### 🎨 `/assets/` - Static Media Assets
- Station logos and branding materials
- Program promotional images
- Default placeholders and icons
- Audio/video thumbnails

#### ⚙️ `/config/` - Configuration Files
```
config/
├── db.php                 # Database connection settings
└── holiday_api_config.php # Holiday API integration settings
```

#### 🎨 `/css/` - Stylesheets
```
css/
├── k5-news-radio.css      # Main application styles
├── modern-design.css      # Modern UI components
├── advanced-components.css # Advanced UI elements
└── advanced-animations.css # Animation libraries
```

#### 📱 `/js/` - JavaScript Modules
```
js/
├── k5-news-radio.js       # Core application logic
├── advanced-audio-player.js # Audio streaming functionality
├── interactive-dashboard.js # Dashboard interactions
├── modern-app.js          # Modern web app features
└── web-components.js      # Reusable web components
```

#### 🔧 `/includes/` - PHP Includes
```
includes/
├── auth.php               # Authentication system
├── functions.php          # Utility functions
├── header.php            # Site header template
├── footer.php            # Site footer template
├── HolidayAPI.php        # Holiday API integration
└── ImageUpload.php       # Image upload utilities
```

#### 📤 `/uploads/` - User Generated Content
```
uploads/
├── advertisements/        # Advertisement images
├── news/                 # News article images
├── members/              # Staff/member photos
├── program_images/       # Program promotional images
└── programs/            # Program-related media
```

#### ⏰ `/cron/` - Automated Tasks
```
cron/
└── auto_sync_holidays.php # Automatic holiday synchronization
```

## 🗄️ Database Schema

The application uses a MySQL database with the following main tables:

| Table | Purpose |
|-------|---------|
| `articles` | News articles and blog posts |
| `article_tags` | Article tagging system |
| `advertisements` | Advertisement management and tracking |
| `program_schedule` | Radio program scheduling |
| `station_members` | Staff and DJ information |
| `events` | Station events and announcements |
| `holidays` | Holiday calendar integration |
| `settings` | System configuration |
| `live_updates` | Real-time content updates |
| `analytics` | Website and advertisement analytics |

## 🚀 Quick Start

### Prerequisites
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: Version 7.4 or higher with extensions:
  - `mysqli` or `pdo_mysql` (database connection)
  - `gd` (image processing)
  - `curl` (API integrations)
  - `json` and `session` support
- **MySQL**: Version 5.7 or higher
- **Modern Web Browser**: Chrome, Firefox, Safari, Edge

### Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/news-radio-cms.git
   cd news-radio-cms
   ```

2. **Set Up Your Web Server**
   - For development: Use XAMPP, WAMP, MAMP, or similar
   - For production: Configure Apache/Nginx to serve from project directory

3. **Database Setup**
   ```sql
   # Create database
   CREATE DATABASE k5_news_radio;
   
   # Import main schema
   mysql -u username -p k5_news_radio < for_exporting.sql
   
   # Import additional modules (if available)
   mysql -u username -p k5_news_radio < news_management.sql
   ```

4. **Configuration**
   - Copy `config/db.php.example` to `config/db.php`
   - Update database credentials:
   ```php
   <?php
   $servername = "localhost";
   $username = "your_username";
   $password = "your_password";
   $dbname = "k5_news_radio";
   ?>
   ```

5. **Set File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/advertisements/
   chmod 755 uploads/news/
   chmod 755 uploads/members/
   ```

6. **Access the Application**
   - Frontend: `http://your-domain.com/`
   - Admin Panel: `http://your-domain.com/admin/`
   - Create your admin account on first visit

## � Configuration

### Environment Setup
Create your configuration file from the example:
```bash
cp config/db.php.example config/db.php
```

### Database Configuration
Update `config/db.php` with your database credentials:
```php
<?php
$servername = "localhost";
$username = "your_db_username";
$password = "your_db_password";
$dbname = "k5_news_radio";
?>
```

### Optional Integrations

#### 📊 Analytics (Google Analytics)
- Configure tracking in Admin Panel → Settings → Analytics
- Add your GA tracking code

#### 🎵 Live Streaming
- Set your stream URL in Admin Panel → Settings → Audio Stream
- Supports most streaming formats (MP3, AAC, etc.)

#### 🌤️ Weather Integration
- Sign up for weather API (OpenWeatherMap recommended)
- Configure API key and location in settings

#### 📱 Social Media
- Connect your social accounts in Admin Panel → Settings → Social Media
- Enable social sharing features

## 🔄 Recent Updates (v2.0)

### ✅ Major Improvements
- **🧹 Complete Code Refactoring**: Restructured codebase for better maintainability
- **📝 Standardized Naming**: Consistent file naming conventions throughout
- **📁 Better Organization**: Improved project structure and file organization
- **🔗 Enhanced Navigation**: Updated all internal links and references
- **💰 Advanced Ad System**: Enhanced advertisement management with detailed analytics
- **🛡️ Security Upgrades**: Improved authentication, input validation, and session management
- **📱 Mobile Optimization**: Better responsive design for all devices
- **⚡ Performance**: Optimized loading times and resource usage

### 🗂️ Archive Cleanup
Moved legacy components to maintain clean codebase:
- Migration and setup scripts
- Debug and testing utilities
- Deprecated SQL schemas
- Previous version backups
- Old documentation files

## 🤝 Contributing

We welcome contributions! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

### Development Setup
1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Make your changes and test thoroughly
4. Commit your changes: `git commit -am 'Add new feature'`
5. Push to the branch: `git push origin feature-name`
6. Submit a pull request

### Code Style
- Follow PSR-12 coding standards for PHP
- Use meaningful variable and function names
- Comment complex logic appropriately
- Ensure mobile responsiveness for frontend changes

## 🐛 Troubleshooting

### Common Issues

**Database Connection Errors**
```bash
# Check database credentials in config/db.php
# Verify MySQL service is running
# Test connection manually
```

**File Upload Issues**
```bash
# Check directory permissions
chmod 755 uploads/
# Verify PHP upload limits in php.ini
```

**Missing Dependencies**
```bash
# Ensure all required PHP extensions are installed
# Check composer dependencies if using package manager
```

For more detailed troubleshooting, see our [Wiki](https://github.com/yourusername/k5-news-radio/wiki) or open an issue.

## � Demo & Screenshots

### Live Demo
🔗 **[View Live Demo](https://k5newsradio.com)** - See the platform in action

### Screenshots
| Feature | Screenshot |
|---------|------------|
| Homepage | ![Homepage](docs/screenshots/homepage.png) |
| Admin Dashboard | ![Admin](docs/screenshots/admin-dashboard.png) |
| Article Management | ![Articles](docs/screenshots/article-management.png) |
| Live Streaming | ![Streaming](docs/screenshots/live-streaming.png) |

*Screenshots available in the `docs/screenshots/` directory*

## 📞 Support & Contact

**K5 News Radio 88.7 FM Olongapo**
- 📻 **Frequency**: 88.7 FM
- 🌐 **Website**: [k5newsradio.com](https://k5newsradio.com)
- 📧 **Email**: contact@k5newsradio.com
-  **Address**: Olongapo City, Philippines

### 🆘 Getting Help
- � Check the [Documentation](https://github.com/yourusername/k5-news-radio/wiki)
- � Report bugs via [GitHub Issues](https://github.com/yourusername/k5-news-radio/issues)
- � Join our [Discussions](https://github.com/yourusername/k5-news-radio/discussions)
- � Email for technical support

## 👥 Development Team

**K5 News Radio Development Team**
- **Version**: 2.0
- **Last Updated**: August 6, 2025
- **License**: MIT License
- **Maintained by**: K5 News Radio Technical Team

### 🎓 Educational Use
This project is excellent for learning:
- **PHP Web Development** - Modern PHP practices and patterns
- **MySQL Database Design** - Relational database structure and optimization
- **Content Management Systems** - Building custom CMS solutions
- **Bootstrap Frontend** - Responsive web design principles
- **Web Security** - Authentication, authorization, and data protection

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Bootstrap team for the excellent CSS framework
- PHP community for continuous language improvements
- All contributors who have helped improve this project
- Radio broadcasting community for inspiration and feedback

---

**⭐ Star this repository if you find it helpful!**

*Built with ❤️ for the broadcasting community*


