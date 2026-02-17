DATABASE SETUP INSTRUCTIONS FOR XAMPP

1. Make sure XAMPP is installed on your system
2. Start XAMPP Control Panel
3. Start Apache and MySQL services
4. Open your browser and go to: http://localhost/Repo/setup_database.php
5. This will create the database and all required tables
6. Once setup is complete, you can access your website at: http://localhost/Repo/

Database Details:
- Host: localhost
- Username: root
- Password: (empty)
- Database Name: repo_db

Admin Login Credentials (after setup):
- Username: admin
- Password: admin123
- Access admin panel at: http://localhost/Repo/interface.php

Troubleshooting:
- If you get a connection error, make sure MySQL service is running in XAMPP
- If the database already exists, the script will not overwrite existing tables
- If you need to reset the database, you can delete the repo_db database in phpMyAdmin and run the setup again