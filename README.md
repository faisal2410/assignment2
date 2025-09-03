# 📝 iBlog - Modern Laravel Blog Application

> A beautiful, feature-rich blogging platform built with Laravel 12, designed for writers, content creators, and bloggers who demand both functionality and elegance.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

## ✨ Features

🎨 **Beautiful UI/UX** - Crafted with Tailwind CSS for a modern, responsive design  
📱 **Mobile-First** - Fully responsive across all devices  
🔍 **SEO Optimized** - Built-in SEO features for better search rankings  
👤 **User Authentication** - Secure login and registration system  
📊 **Admin Dashboard** - Comprehensive content management  
💬 **Comment System** - Engaging reader interaction  
🏷️ **Categories & Tags** - Organize content efficiently  
🔎 **Advanced Search** - Find content quickly and easily  
📈 **Analytics Ready** - Track your blog's performance  

## 🛠 Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| **Laravel** | 12.x | Backend Framework |
| **PHP** | 8+ | Server-side Language |
| **MySQL** | 8.0+ | Database |
| **Tailwind CSS** | 3.x | Styling Framework |
| **Vite** | Latest | Asset Bundling |


## 🚀 Quick Start Guide

### Prerequisites
- PHP 8.0 or higher
- Composer
- Node.js & npm
- MySQL 8.0+

### Installation Steps

1. **📥 Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/iblog.git
   cd iblog
   ```

2. **🎼 Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **📦 Install Node Dependencies**
   ```bash
   npm install
   ```

4. **⚙️ Environment Setup**
   ```bash
   cp .env.example .env
   ```
   
   Then update your `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=iblog
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **🔑 Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **🗄️ Database Setup**
   ```bash
   # Create database tables
   php artisan migrate
   
   # Seed with sample data (optional)
   php artisan db:seed
   ```

7. **🎨 Build Assets**
   ```bash
   # For development
   npm run dev
   
   # For production
   npm run build
   ```

8. **🚀 Start the Server**
   ```bash
   php artisan serve
   ```

9. **🌐 Access Your Blog**
   
   Open your browser and navigate to: **http://127.0.0.1:8000**

## 🔧 Development Commands

```bash
# Watch for file changes (development)
npm run dev

# Build for production
npm run build

# Run tests
php artisan test

# Clear application cache
php artisan cache:clear

# Generate IDE helper files
php artisan ide-helper:generate
```


## 🙏 Acknowledgments

- Laravel team for the amazing framework
- Tailwind CSS for the utility-first CSS framework
- The open-source community for inspiration and support

## 📞 Support

- 📧 Email: support@iblog.com
- 🐛 Issues: [GitHub Issues](https://github.com/yourusername/iblog/issues)
- 💬 Discussions: [GitHub Discussions](https://github.com/yourusername/iblog/discussions)

---

<div align="center">
  <strong>Made with ❤️ by developers, for bloggers</strong>
  <br>
  <a href="#top">Back to top ⬆️</a>
</div>