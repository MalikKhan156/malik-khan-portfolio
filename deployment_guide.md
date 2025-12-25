# Portfolio Deployment Guide

## Pre-Deployment Checklist

### 1. Update Configuration
- Update `includes/config.php` with live database credentials
- Change `$baseUrl` to your live domain
- Update file paths if needed

### 2. Database Setup
Create these tables in your live database:

```sql
-- Admin table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- About section
CREATE TABLE about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    cv_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contact info
CREATE TABLE contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    dob DATE,
    gender VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Experience
CREATE TABLE experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Education
CREATE TABLE education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(100) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    description TEXT,
    completion_year YEAR,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Skills
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    percentage INT NOT NULL,
    category VARCHAR(20) NOT NULL,
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    technologies VARCHAR(255),
    project_link VARCHAR(255),
    github_link VARCHAR(255),
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Certificates
CREATE TABLE certificate (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    issuer VARCHAR(100),
    completion_date DATE,
    certificate_link VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Social Links
CREATE TABLE social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Interests
CREATE TABLE interests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(50),
    FOREIGN KEY (contact_id) REFERENCES contact_info(id)
);
```

### 3. Insert Sample Data

```sql
-- Insert admin user
INSERT INTO admin (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');

-- Insert contact info
INSERT INTO contact_info (phone, email, address, dob, gender) VALUES 
('9137522282', 'malik@example.com', 'Your Address', '1995-01-01', 'Male');

-- Insert about info
INSERT INTO about (title, content) VALUES 
('PHP Developer', 'I am a passionate Full Stack Developer with expertise in PHP, Laravel, and CodeIgniter frameworks.');
```

## Deployment Methods

### Method 1: 000webhost (Free)

1. **Sign up** at 000webhost.com
2. **Create website** with subdomain
3. **Upload files:**
   - Go to File Manager
   - Upload your project zip
   - Extract in public_html folder
4. **Create database:**
   - Go to Database section
   - Create MySQL database
   - Note down credentials
5. **Update config.php:**
   ```php
   $host = 'localhost';
   $dbname = 'your_db_name';
   $username = 'your_db_user';
   $password = 'your_db_password';
   $baseUrl = 'https://yoursite.000webhostapp.com/';
   ```

### Method 2: Hostinger (Paid)

1. **Purchase hosting** plan
2. **Access cPanel**
3. **Upload via File Manager** or FTP
4. **Create database** in MySQL section
5. **Update configuration**

### Method 3: GitHub Pages + Netlify (Static)

If you want to convert to static HTML:
1. Remove PHP code
2. Use static HTML content
3. Deploy to GitHub Pages or Netlify

### Method 4: Heroku (Free Tier)

1. **Install Heroku CLI**
2. **Create Procfile:**
   ```
   web: vendor/bin/heroku-php-apache2 public/
   ```
3. **Create composer.json:**
   ```json
   {
     "require": {
       "php": "^7.4.0"
     }
   }
   ```
4. **Deploy:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   heroku create your-app-name
   git push heroku main
   ```

## Post-Deployment Steps

1. **Test all functionality**
2. **Upload your photo** to images folder
3. **Upload CV** to uploads folder
4. **Access admin panel** at yoursite.com/admin/login.php
5. **Add your content** through admin panel

## Troubleshooting

### Common Issues:
- **Database connection errors:** Check config.php credentials
- **File upload issues:** Check folder permissions (755)
- **Image not showing:** Verify file paths and baseUrl
- **Admin login not working:** Reset password in database

### File Permissions:
```bash
chmod 755 uploads/
chmod 755 images/
chmod 644 *.php
```

## Security Tips

1. **Change default admin password**
2. **Use strong database passwords**
3. **Keep PHP updated**
4. **Regular backups**
5. **Use HTTPS** (most hosts provide free SSL)

## Domain Setup

If you have a custom domain:
1. **Point nameservers** to hosting provider
2. **Update baseUrl** in config.php
3. **Setup SSL certificate**

## Maintenance

- **Regular backups** of database and files
- **Update content** through admin panel
- **Monitor site performance**
- **Keep software updated**