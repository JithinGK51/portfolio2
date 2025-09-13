# 🚀 Professional Portfolio Website

A modern, fully responsive personal portfolio website with dual themes (Beach Light & Space Dark), built with HTML, CSS, JavaScript (frontend) and PHP + MySQL (backend). Features include a public portfolio side and a private admin panel for managing content.

## ✨ Features

### 🌐 Public Portfolio
- **Dual Theme System**: Beautiful Beach theme (light) and Space theme (dark) with smooth transitions
- **Landing Page**: Profile picture, name, tagline with advanced animations
- **Theme Toggle**: Seamless switching between Beach and Space themes with localStorage persistence
- **About Section**: Editable bio, skills with animated progress bars, social media links
- **Projects Section**: Showcase projects with glassmorphism hover effects
- **Resume Section**: Downloadable resume (editable via admin)
- **Blog Section**: Simple blog with posts from database
- **Contact Section**: Contact form with email notifications
- **Analytics**: Visitor tracking and project click statistics
- **Responsive Design**: Mobile-first approach with perfect scaling

### 🔐 Admin Panel
- **Authentication**: Secure login system with secret key management
- **Dashboard**: Overview statistics and quick actions
- **Profile Management**: Update profile information, images, resume
- **Projects Management**: Add, edit, delete projects with image uploads
- **Skills Management**: Manage skills with proficiency percentages
- **Blog Management**: Create, edit, delete blog posts
- **Messages & Analytics**: View contact submissions and visitor stats
- **API Endpoints**: RESTful API for portfolio management

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+, MySQL 5.7+
- **Styling**: Modern CSS with CSS Variables, Flexbox, Grid
- **Animations**: Advanced CSS animations, JavaScript interactions
- **Design**: Glassmorphism, modern UI/UX principles, dual theme system
- **Responsive**: Mobile-first design approach
- **API**: RESTful API with JSON responses
- **Security**: Password hashing, prepared statements, input validation

## 🎨 Theme System

### 🌊 Beach Theme (Light Mode)
- **Colors**: Ocean blues, sandy beiges, coral accents
- **Animations**: Floating waves, seagulls, beach shells, sun rays
- **Mood**: Fresh, energetic, summery
- **Elements**: Animated waves, floating shells, UV rays, seafoam sparkles

### 🌌 Space Theme (Dark Mode)
- **Colors**: Deep purples, cosmic blues, starry golds
- **Animations**: Twinkling stars, orbiting planets, comet trails, aurora waves
- **Mood**: Mysterious, professional, cosmic
- **Elements**: Animated stars, floating planets, nebula clouds, aurora borealis

## 📁 Project Structure

```
portfolio/
├── index.php                    # Main portfolio page
├── process_contact.php          # Contact form handler
├── track_project_click.php      # Analytics tracker
├── certificates.php             # Certificates page
├── config/
│   └── database.php            # Database configuration & initialization
├── includes/
│   └── functions.php           # Backend functions & logic
├── admin/
│   ├── index.php               # Admin dashboard
│   ├── login.php               # Admin login
│   ├── logout.php              # Admin logout
│   ├── profile.php             # Profile management
│   ├── projects.php            # Projects management
│   ├── skills.php              # Skills management
│   ├── blog.php                # Blog management
│   ├── messages.php            # Messages management
│   ├── analytics.php           # Analytics dashboard
│   └── secret_keys_api.php     # Secret keys management
├── api/
│   ├── index.php               # API router
│   ├── auth.php                # Authentication endpoints
│   ├── secret-keys.php         # Secret keys API
│   ├── status.php              # API status
│   └── README.md               # API documentation
├── assets/
│   ├── css/
│   │   ├── style.css           # Main portfolio styles with themes
│   │   └── admin.css           # Admin panel styles
│   ├── js/
│   │   ├── main.js             # Main portfolio JavaScript
│   │   └── admin.js            # Admin panel JavaScript
│   ├── images/                 # Image assets
│   ├── uploads/                # User uploaded files
│   └── resume/                 # Resume files
├── db/
│   └── portfolio_db.sql        # Database schema
└── README.md                   # This file
```

## 🔌 API Endpoints

The portfolio includes a comprehensive REST API for managing content:

### Authentication
- `POST /api/auth/login` - Admin login
- `POST /api/auth/logout` - Admin logout
- `POST /api/auth/verify` - Verify secret key

### Secret Keys Management
- `GET /api/secret-keys` - Get all active secret keys
- `POST /api/secret-keys` - Create new secret key
- `PUT /api/secret-keys/{id}` - Reactivate secret key
- `DELETE /api/secret-keys/{id}` - Deactivate secret key

### System Status
- `GET /api/status` - Get API health and system information

For detailed API documentation, see [API README](./api/README.md)

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or XAMPP/WAMP
- Modern web browser

### Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/JithinGK51/portfolio2.git
   cd portfolio2
   
   # Or download and extract to your web server directory
   ```

2. **Database Setup**
   - Create a MySQL database named `portfolio_db`
   - Update database credentials in `config/database.php` if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'portfolio_db');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

3. **Web Server Configuration**
   - Place files in your web server directory (e.g., `htdocs/` for XAMPP)
   - Ensure PHP and MySQL are running
   - Set proper file permissions

4. **First Run**
   - Visit your portfolio URL (e.g., `http://localhost/portfolio/`)
   - The database will be automatically initialized with sample data
   - Default admin credentials:
     - Email: `admin@portfolio.com`
     - Password: `admin123`

5. **Admin Access**
   - Visit `http://localhost/portfolio/admin/`
   - Login with default credentials
   - **Important**: Change the default password after first login!

## 🎨 Customization

### Profile Information
1. Login to admin panel
2. Go to Profile section
3. Update your name, tagline, bio, social links
4. Upload profile picture and resume

### Projects
1. In admin panel, go to Projects section
2. Add new projects with:
   - Title and description
   - Project image
   - Tags (comma-separated)
   - GitHub and live demo links

### Skills
1. Go to Skills section in admin
2. Add/remove skills with proficiency percentages
3. Skills will automatically display with animated progress bars

### Blog Posts
1. Navigate to Blog section
2. Create new posts with title, content, and featured image
3. Posts automatically appear on the public portfolio

## 🔧 Configuration

### Database Settings
Edit `config/database.php` to change database connection details.

### Email Settings
The contact form uses PHP's built-in `mail()` function. For production:
- Configure your server's mail settings
- Or integrate with services like SendGrid, Mailgun, etc.

### File Uploads
- Maximum image size: 5MB
- Supported formats: JPG, PNG, GIF, WebP
- Upload directory: `assets/images/`

## 🎭 Features in Detail

### Frontend Animations
- **Smooth scrolling** navigation
- **Fade-in effects** on scroll
- **Hover animations** with glassmorphism
- **Skill progress bars** with CSS animations
- **Parallax effects** on hero section
- **Typing effect** for hero title

### Responsive Design
- **Mobile-first** approach
- **CSS Grid** and **Flexbox** layouts
- **Breakpoints**: 480px, 768px, 1024px
- **Touch-friendly** mobile navigation

### Dual Theme System
- **CSS Variables** for dynamic theme switching
- **localStorage** persistence across sessions
- **Smooth transitions** between Beach and Space themes
- **Advanced animations** specific to each theme
- **Responsive design** that adapts to both themes
- **Automatic icon updates** and visual feedback

### Admin Features
- **Form validation** with real-time feedback
- **Image upload** with drag & drop
- **Search and filter** functionality
- **Sortable tables** for data management
- **Confirmation dialogs** for destructive actions

## 🔒 Security Features

- **Password hashing** with bcrypt
- **Prepared statements** for SQL queries
- **Input sanitization** and validation
- **Session management** for admin authentication
- **CSRF protection** through form tokens

## 📱 Browser Support

- **Modern browsers**: Chrome 80+, Firefox 75+, Safari 13+, Edge 80+
- **Mobile browsers**: iOS Safari 13+, Chrome Mobile 80+
- **Progressive enhancement** for older browsers

## 🚀 Performance Features

- **Lazy loading** for images
- **CSS animations** with hardware acceleration
- **Minimal JavaScript** footprint
- **Optimized database** queries
- **Responsive images** with proper sizing

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check MySQL service is running
   - Verify database credentials in `config/database.php`
   - Ensure database `portfolio_db` exists

2. **Images Not Uploading**
   - Check file permissions on `assets/images/` directory
   - Verify PHP file upload settings in `php.ini`
   - Check maximum file size limits

3. **Admin Login Issues**
   - Default credentials: `admin@portfolio.com` / `admin123`
   - Clear browser cache and cookies
   - Check PHP session configuration

4. **Contact Form Not Working**
   - Verify `process_contact.php` is accessible
   - Check server mail configuration
   - Review browser console for JavaScript errors

### Debug Mode
Enable error reporting by adding to the top of PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🔄 Updates & Maintenance

### Regular Tasks
- **Backup database** regularly
- **Update PHP** to latest stable version
- **Monitor logs** for errors
- **Update dependencies** as needed

### Content Updates
- **Profile information**: Update through admin panel
- **Projects**: Add new work regularly
- **Blog posts**: Keep content fresh and engaging
- **Skills**: Update proficiency levels

## 📈 Analytics & Insights

The portfolio tracks:
- **Visitor counts** and page views
- **Project click** statistics
- **Contact form** submissions
- **User engagement** metrics

View analytics in the admin dashboard under the Analytics section.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🌟 Unique Features

### Advanced Theme System
- **Beach Theme**: Ocean-inspired design with floating waves, seagulls, and beach elements
- **Space Theme**: Cosmic design with twinkling stars, orbiting planets, and aurora effects
- **Smooth Transitions**: Seamless switching between themes with animated elements
- **Responsive Animations**: All theme elements scale perfectly across devices

### Professional API
- **RESTful Design**: Clean, well-documented API endpoints
- **Secret Key Management**: Secure authentication system
- **Real-time Status**: API health monitoring and system information
- **JSON Responses**: Consistent, structured API responses

### Modern Development Practices
- **Mobile-First**: Responsive design that works on all devices
- **Performance Optimized**: Fast loading with minimal JavaScript
- **Security Focused**: Input validation, prepared statements, password hashing
- **Clean Code**: Well-structured, commented, and maintainable codebase

## 🙏 Acknowledgments

- **Font Awesome** for icons
- **Google Fonts** for typography
- **Modern CSS** techniques and best practices
- **PHP community** for excellent documentation
- **GitHub** for hosting and version control

## 📞 Support

For support or questions:
- Check the troubleshooting section above
- Review PHP and MySQL error logs
- Ensure all prerequisites are met
- Test with default data first

---

**Happy coding! 🎉**

Your portfolio website is now ready to showcase your skills and projects to the world!
