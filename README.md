# Laravel Mail Image Generator

A Laravel application that generates personalized images and sends them via email to users. This system allows you to create custom email templates with dynamic text overlays on images.

## ✨ Features

- **Image Template Management**: Upload and manage image templates for email campaigns
- **Dynamic Text Overlays**: Add personalized text to images using placeholders
- **Email Automation**: Automatically generate personalized images and send emails to users
- **Queue System**: Process image generation and email sending in background jobs
- **DataTables Integration**: Manage templates with a responsive data table interface
- **Command Line Interface**: Send emails via Artisan commands
- **Responsive Design**: Bootstrap-based UI that works on all devices

### Available Placeholders
- `#NAME` - User's name
- `#EMAIL` - User's email address  
- `#POINT` - Random point value (0-1000)

## 🛠️ Technology Stack

- **Framework**: Laravel 12.x
- **PHP**: ^8.2
- **Image Processing**: Intervention Image v3.11
- **Frontend**: Bootstrap + Vite
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Queue**: Database driver (configurable)
- **Email**: Configurable (Log, SMTP, Mailgun, etc.)

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- GD or Imagick extension for image processing

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd laravel-mail-image-generator
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database file (if using SQLite)
touch database/database.sqlite
```

### 4. Database Setup
```bash
# Run migrations
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

### 5. Storage Setup
```bash
# Create storage symlink for public access to uploaded files
php artisan storage:link
```

### 6. Build Assets
```bash
# For development
npm run dev

# For production
npm run build
```

## ⚡ Quick Start (Development)

Run all services simultaneously:
```bash
composer run dev
```

This command starts:
- Laravel development server (http://localhost:8000)
- Queue worker
- Vite asset compiler  
- Application logs (Laravel Pail)

### Or run services individually:
```bash
# Start development server
php artisan serve

# Start queue worker (in separate terminal)
php artisan queue:work

# Start asset watcher (in separate terminal)
npm run dev
```

## 📖 Usage Guide

### Creating Email Templates

1. **Access the Application**
   - Navigate to `http://localhost:8000`
   - You'll be redirected to the Mail Images dashboard

2. **Add New Template**
   - Click "Tambah Data" (Add Data) button
   - Fill in the template details:
     - **Title**: Name for your template
     - **Image**: Upload JPG, JPEG, or PNG file
     - **Text Elements**: Add dynamic text overlays by specifying:
       - Placeholder type (#NAME, #EMAIL, #POINT)
       - X coordinate (pixels from left)
       - Y coordinate (pixels from top)
   - Set publish date (optional)

3. **View Templates**
   - Browse all templates in the data table
   - Click the eye icon to view template details
   - Use search, sorting, and pagination features

### Sending Emails

#### Via Command Line
```bash
# Send emails using the latest template
php artisan emails:send
```

#### Via Queue Jobs
The system automatically queues email jobs when triggered. Each job:
1. Generates personalized images for all users
2. Sends individual emails with embedded images
3. Logs success/failure information

## 🗂️ Project Structure

```
app/
├── Console/Commands/
│   └── SendEmails.php              # Artisan command for sending emails
├── DataTables/
│   └── MailImageDataTable.php      # DataTable for template management
├── Http/
│   ├── Controllers/
│   │   └── MailImageController.php # CRUD operations for templates
│   └── Requests/
│       └── MailImageRequest.php    # Form validation
├── Jobs/
│   └── GenerateImageAndSendEmail.php # Background job for email processing
├── Mail/
│   └── ScheduledTestMail.php       # Email template
├── Models/
│   ├── MailImage.php               # Template model
│   └── User.php                    # User model
└── Services/
    └── GenerateImageService.php    # Image processing logic

database/migrations/
├── *_create_mail_images_table.php  # Template storage schema
└── ...                            # Laravel default migrations

resources/views/
├── emails/
│   └── scheduled.blade.php         # Email template view
├── pages/mail_image/
│   ├── create.blade.php           # Template creation form
│   ├── index.blade.php            # Template listing
│   └── show.blade.php             # Template details
└── layouts/
    └── app.blade.php              # Main layout
```

## ⚙️ Configuration

### Email Configuration
Edit `.env` file:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS="noreply@yoursite.com"
MAIL_FROM_NAME="Your Site Name"
```

### Queue Configuration
```env
QUEUE_CONNECTION=database
```

For production, consider using Redis:
```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### Database Configuration
For MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 🧪 Testing

```bash
# Run all tests
composer run test

# Run specific test file
php artisan test tests/Feature/MailImageTest.php
```

## 🔧 Artisan Commands

```bash
# Send emails with latest template
php artisan emails:send

# Queue management
php artisan queue:work          # Start queue worker
php artisan queue:failed        # List failed jobs
php artisan queue:retry all     # Retry failed jobs

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## 📁 File Storage

- **Uploaded Templates**: `storage/app/public/mail_image_path/`
- **Generated Images**: `storage/app/public/generated_images/`
- **Public Access**: Files accessible via `/storage/` URL after running `php artisan storage:link`

## 🔒 Security Notes

- Image uploads are validated for file type (JPG, JPEG, PNG only)
- File names are timestamped to prevent conflicts
- Generated images are stored securely in storage directory
- All forms include CSRF protection

## 🚀 Deployment

### Production Setup
1. Set environment to production:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize for performance:
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   npm run build
   ```

3. Set up queue worker as a daemon:
   ```bash
   # Using supervisor or systemd
   php artisan queue:work --daemon
   ```

4. Configure web server (Nginx/Apache) to point to `public/` directory

## 🐛 Troubleshooting

### Common Issues

**Image processing fails:**
- Ensure GD or Imagick extension is installed
- Check file permissions on storage directories

**Queue jobs not processing:**
- Verify queue worker is running: `php artisan queue:work`
- Check database connection for database queue driver

**Font not found:**
- Ensure `public/fonts/LexendMega-VariableFont_wght.ttf` exists
- Check file permissions

**Storage link broken:**
- Run `php artisan storage:link`
- Verify web server has permission to create symlinks

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📞 Support

If you encounter any issues or have questions:
1. Check the troubleshooting section above
2. Review Laravel documentation for framework-specific issues
3. Create an issue in the project repository