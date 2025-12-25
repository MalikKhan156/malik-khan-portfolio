# 🚀 Malik Khan - Portfolio Website

A modern, responsive portfolio website built with PHP, featuring a clean design and smooth animations.

![Portfolio Preview](https://via.placeholder.com/800x400/1f2937/ffffff?text=Malik+Khan+Portfolio)

## ✨ Features

- **Responsive Design** - Works perfectly on all devices
- **Modern UI/UX** - Clean, professional interface with smooth animations
- **Admin Panel** - Easy content management system
- **Dynamic Content** - Database-driven portfolio sections
- **Contact Form** - Functional contact form with email integration
- **CV Download** - Direct resume download functionality
- **Animated Background** - Beautiful star field animation
- **Performance Optimized** - Fast loading and smooth interactions

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript, Tailwind CSS
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Icons:** Font Awesome
- **Animations:** CSS3 Animations & Transitions

## 📋 Sections

- **Hero Section** - Introduction with call-to-action buttons
- **About Me** - Personal information and professional summary
- **Experience & Education** - Career timeline and academic background
- **Skills** - Technical skills with progress bars
- **Projects** - Portfolio of completed projects
- **Contact** - Contact form and personal details

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/malik-khan-portfolio.git
   cd malik-khan-portfolio
   ```

2. **Database Setup**
   - Create a MySQL database
   - Import the database structure (see deployment_guide.md)
   - Update database credentials in `includes/config.php`

3. **Configuration**
   ```php
   // Update includes/config.php
   $host = 'localhost';
   $dbname = 'your_database_name';
   $username = 'your_username';
   $password = 'your_password';
   $baseUrl = 'http://localhost/your-project-folder/';
   ```

4. **File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 images/
   ```

5. **Access the website**
   - Frontend: `http://localhost/your-project-folder/`
   - Admin Panel: `http://localhost/your-project-folder/admin/login.php`
   - Default Admin: username: `admin`, password: `admin123`

## 📁 Project Structure

```
malik-khan-portfolio/
├── admin/                  # Admin panel files
│   ├── dashboard.php
│   ├── login.php
│   └── manage_*.php
├── includes/              # Configuration and common files
│   ├── config.php
│   ├── header.php
│   └── footer.php
├── images/               # Profile images
├── uploads/              # CV and uploaded files
├── vendor/               # Composer dependencies
├── index.php            # Main portfolio page
├── download_cv.php      # CV download handler
├── send_email.php       # Contact form handler
└── README.md
```

## 🎨 Customization

### Colors & Theme
The website uses a neutral gray theme. You can customize colors by modifying the CSS variables in `index.php`:

```css
/* Update color variables */
:root {
  --primary-color: #your-color;
  --secondary-color: #your-color;
}
```

### Content Management
Use the admin panel to update:
- Personal information
- Experience and education
- Skills and projects
- Contact details

## 🌐 Deployment

### Free Hosting Options
- **000webhost** - Free PHP hosting
- **InfinityFree** - Free hosting with MySQL
- **Heroku** - Free tier available

### Paid Hosting
- **Hostinger** - Affordable shared hosting
- **DigitalOcean** - VPS hosting
- **AWS** - Cloud hosting

See `deployment_guide.md` for detailed deployment instructions.

## 📱 Responsive Design

The portfolio is fully responsive and tested on:
- Desktop (1920px+)
- Laptop (1024px - 1919px)
- Tablet (768px - 1023px)
- Mobile (320px - 767px)

## 🔧 Admin Panel Features

- **Dashboard** - Overview of all content
- **About Management** - Update personal information
- **Experience Management** - Add/edit work experience
- **Education Management** - Manage educational background
- **Skills Management** - Update technical skills
- **Projects Management** - Portfolio project management
- **Contact Management** - Update contact information

## 📧 Contact Form

The contact form includes:
- Client-side validation
- Server-side processing
- Email integration (configure SMTP in send_email.php)
- Spam protection

## 🔒 Security Features

- Password hashing for admin accounts
- SQL injection prevention with PDO
- XSS protection with htmlspecialchars
- File upload validation
- Session management

## 🚀 Performance

- Optimized CSS and JavaScript
- Lazy loading for images
- Minified assets
- Efficient database queries
- Caching headers

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📞 Support

If you have any questions or need help with setup, feel free to:
- Open an issue on GitHub
- Contact me through the portfolio contact form

## 🙏 Acknowledgments

- **Tailwind CSS** - For the utility-first CSS framework
- **Font Awesome** - For the beautiful icons
- **Google Fonts** - For the typography

---

**Made with ❤️ by Malik Khan**

⭐ Star this repository if you found it helpful!