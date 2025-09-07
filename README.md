Library Management System

A comprehensive, robust, and modern Library Management System built with Laravel 12. This application provides a complete solution for managing books, members, and borrowing workflows, featuring a role-based access system for Admins, Librarians, and Members.

The system is designed with a clean, responsive user interface built with Bootstrap 5 and a powerful backend that includes automated email notifications, background job processing for heavy tasks, and a secure RESTful API for external use.

Key Features
Admin (role_id: 1)
Complete Oversight: View a dynamic dashboard with key library statistics, including total books, members, librarians, and overdue items.

User Management: Full CRUD (Create, Read, Update, Delete) functionality for managing both Librarian and Member accounts.

Catalog Management: Full CRUD functionality for the library's catalog, including Books, Authors, and Genres, with support for cascade deletes.

System Integrity: View a dedicated list of all overdue books and access bulk import tools.

Reporting: Generate and download detailed reports for library activity in both PDF and Excel (CSV) formats.

Librarian (role_id: 2)
Operational Dashboard: Access a dashboard focused on daily circulation statistics and key metrics.

Circulation Desk:

Request Management: Approve or reject borrowing requests from members for available books.

Reservation Management: View and manage the waiting list for unavailable books.

Issue & Return: Manage the complete lifecycle of a book loan, including automatic late fee calculation.

Overdue Management: View a dedicated, searchable list of all overdue books.

Catalog & Member Management: Full CRUD functionality for Books, Authors, Genres, and Members.

Bulk Data Imports: Upload a single file to bulk import new data.

Books: Upload a .zip archive containing a books.csv file and an images folder to import books with their cover images.

Members: Upload a .csv file to import new member accounts.

All processing is handled safely in the background using a queued job.

Member (role_id: 3)
Secure Authentication: A complete, secure registration and login system with mandatory OTP Email Verification and a "Forgot Password" workflow.

Personal Dashboard: View a personalized dashboard summarizing current loans and overdue books.

Public & Member Catalog: Browse the library's complete book collection, with real-time availability status, even when not logged in.

Borrowing & Reservations:

Request to Borrow: Request to borrow a book that is currently available.

Reserve a Copy: If a book is unavailable, place a reservation to join the waiting list.

Personal Account Management:

My History: View a complete, paginated history of all current and past borrowings.

My Reservations: View a dedicated list of active reservations and your position in the queue.

My Profile: Update personal information such as name, email, phone number, and address.

Technical Stack
Backend: Laravel 12 (PHP 8.3)

Frontend: Bootstrap 5, SCSS, Vite for asset bundling.

Database: MySQL

Background Jobs: Laravel Queues (using the Database Driver).

Automated Tasks: Laravel Scheduler.

PDF Generation: barryvdh/laravel-dompdf

API Authentication: Laravel Sanctum

🚀 Setup for Local Development
Follow these steps to get the project running on your local development machine. Instructions are provided for both Ubuntu (Linux) and Windows.

Prerequisites
Ubuntu: PHP 8.2+, Composer, Node.js & npm, MySQL, Apache/Nginx

Windows: A local server environment like XAMPP or Laragon, which includes PHP, Composer, Node.js, MySQL, and Apache.

1. Clone & Install Dependencies
# Clone the repository
git clone <your-repo-url>
cd library-management-system

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install


2. Environment Configuration
# Create your environment file from the example
cp .env.example .env

# Generate a new unique application key
php artisan key:generate


Next, open your .env file and configure your database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD). Also, configure your MAIL_ variables (using Mailtrap.io is highly recommended) and set QUEUE_CONNECTION=database.

3. Database & Assets
# Run all database migrations to create the necessary tables
php artisan migrate

# Compile CSS and JavaScript files for the first time
npm run build

# Create the symbolic link for file storage (to view uploaded images)
php artisan storage:link

# Clear all application caches
php artisan optimize:clear


4. Web Server Configuration (Virtual Host)
On Ubuntu (with Apache)
Create a new virtual host configuration file:

sudo nano /etc/apache2/sites-available/library.local.conf


Paste the following, ensuring the paths are correct:

<VirtualHost *:80>
    ServerName library.local
    DocumentRoot /path/to/your/project/public

    <Directory /path/to/your/project/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>


Enable the new site and restart Apache:

sudo a2ensite library.local.conf
sudo a2enmod rewrite
sudo systemctl restart apache2


Edit your hosts file: sudo nano /etc/hosts and add the line: 127.0.0.1   library.local

On Windows (with XAMPP)
Edit your Apache httpd-vhosts.conf file, located at C:\xampp\apache\conf\extra\httpd-vhosts.conf. Add the following to the end of the file, using your correct project path:

<VirtualHost *:80>
    DocumentRoot "C:/path/to/your/project/public"
    ServerName library.local
</VirtualHost>


Edit your hosts file as an administrator. It's located at C:\Windows\System32\drivers\etc\hosts. Add the following line to the end:

127.0.0.1   library.local


Restart the Apache service from the XAMPP control panel.

5. Running the Application
To run the application for development, you need to start two background processes in two separate terminals:

Start the Vite development server for asset hot-reloading:

npm run dev


Start the queue worker to process background jobs (like emails):

php artisan queue:work


You can now access your application at http://library.local in your browser.

⚙️ Production Automation
For a live server, you must automate the background processes.

1. The Scheduler (The "Alarm Clock")
On Ubuntu
The Laravel Scheduler is run by a single Cron job.

Run crontab -e.

Add the following line to automate your daily tasks:

* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1


On Windows
The alternative to Cron is the built-in Task Scheduler.

Open Task Scheduler.

Click "Create Basic Task...".

Trigger: Set it to run "Daily" and repeat "every 1 minute" indefinitely.

Action: "Start a program".

Program/script: C:\path\to\your\php\php.exe

Add arguments: artisan schedule:run

Start in: C:\path\to\your\project

2. The Queue Worker (The "24/7 Assistant")
On Ubuntu
The best practice is to use Supervisor.

Install Supervisor: sudo apt-get install supervisor

Create a configuration file at /etc/supervisor/conf.d/libraryms-worker.conf:

[program:libraryms-worker]
command=php /path-to-your-project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/path-to-your-project/storage/logs/worker.log


Start the worker:

sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start libraryms-worker:*


On Windows
The best alternative is NSSM (the Non-Sucking Service Manager).

Download NSSM and place nssm.exe in a known location (e.g., C:\NSSM).

Open Command Prompt as an Administrator and run: C:\NSSM\nssm.exe install LibraryMSWorker

A GUI will open. Configure it:

Application Path: C:\path\to\your\php\php.exe

Startup directory: C:\path\to\your\project

Arguments: artisan queue:work --sleep=3 --tries=3

Click "Install service". The queue worker will now run as a permanent Windows Service.

3. Managing Automation (Stopping/Starting)
On Ubuntu
To stop the Queue Worker:

sudo supervisorctl stop libraryms-worker:*

To start the Queue Worker again:

sudo supervisorctl start libraryms-worker:*

To check the status:

sudo supervisorctl status

To remove the Scheduler:

Run crontab -e.

Delete the line for the schedule:run command.

Save and exit the file.

On Windows
To stop the Queue Worker:

Open the Services application.

Find the "LibraryMSWorker" service in the list.

Right-click it and select "Stop".

(Alternatively, from an admin command prompt: nssm stop LibraryMSWorker)

To start the Queue Worker again:

In the Services application, right-click it and select "Start".

(Alternatively, from an admin command prompt: nssm start LibraryMSWorker)

To remove the Scheduler:

Open Task Scheduler.

Find your Laravel task in the "Task Scheduler Library".

Right-click it and select "Delete".

🌐 RESTful API
The application exposes a RESTful API for external use (e.g., a mobile app).

Public Endpoints
GET /api/books: List all books.

GET /api/books/{id}: Get details for a single book.

GET /api/authors: List all authors.

GET /api/genres: List all genres.

POST /api/login: Authenticate with email and password to receive a Sanctum API token.

Protected Endpoints
These endpoints require a valid Sanctum API token sent as a Bearer token in the Authorization header.

GET /api/user: Get the authenticated user's details.

POST /api/logout: Revoke the current API token.

GET /api/members/{id}/history: Retrieve a specific member's borrowing history.ss