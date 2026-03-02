# Lost and Found Information System

The Lost and Found Information System comprises two modules: Public and Management sites.

## Management Site
Accessible only to system administrators and staff, it requires valid credentials for access. Administrators manage system data, including user lists, categories, items, and system information. Staff members have limited permissions. Additionally, the management site enables dynamic updates to select public site content.

## Public Site
Visitors can explore published unclaimed items, view various page content, and send inquiries or concerns. The posted item list can be filtered by category for easy navigation.
This web application simplifies lost and found item management, enhancing user experience and efficiency.

## Features and Functionalities

### Management

- **Login and Logout**
- **Dashboard**
- **List Summary**
- **Image Slider**
- **Category Management**
  - Add New Category
  - List All Categories
  - View Category Details
  - Update Category Details
  - Delete Category
- **Item Management**
  - Add New Item
  - List All Items
  - View Item Details
  - Update Item Details
  - Delete Item
- **User Management**
  - Add New User
  - List All Users
  - Update User Details
  - Delete User
- **Messages Management**
  - List All Messages/Inquiries
  - Read Message Details
  - Delete Message
- **Page Management**
  - Home Page Content
  - "About Us" Content
  - Update Contact Information
  - Update Account Details
  - Update System Information

### Public Site

- **Home Page**
- **List All Published Lost and Found Items**
- **Filter Lost and Found Item List by Category**
- **Post an Item that has been found (subject to approval)**
- **"About Us" Page**
- **Contact Information Page**
- **Send Message**

### How To Run ?

**Requirements:**
1. PHP 7.4 or higher
2. MySQL 5.7 or higher
3. You already have MySQL80 service running

**Quick Setup (Recommended):**

1. **Download PHP:**
   - Go to https://windows.php.net/download/
   - Download the **Non Thread Safe** version (x64) ZIP file
   - Extract to `C:\php`
   - Add `C:\php` to your PATH environment variable

2. **Setup Database:**
   ```bash
   # Run the database setup script
   php setup_database.php
   ```

3. **Run the Application:**
   ```bash
   # Using PowerShell script (recommended)
   .\setup_and_run.ps1
   
   # Or using batch file
   setup_and_run.bat
   
   # Or manually
   php -S localhost:8000
   ```

**Manual Setup:**

1. **Database Setup:**
   - Open MySQL command line or MySQL Workbench
   - Run: `CREATE DATABASE lfis_db;`
   - Run: `USE lfis_db;`
   - Run: `SOURCE C:/Users/Pranav Bisht/Desktop/Lost-And-Found-main/database/lfis_db.sql;`

2. **Start the Server:**
   ```bash
   cd "C:\Users\Pranav Bisht\Desktop\Lost-And-Found-main"
   php -S localhost:8000
   ```

**Access the Application:**
- Public site: http://localhost:8000
- Admin panel: http://localhost:8000/admin
- Default admin credentials:
  - Username: admin
  - Password: admin123

**Troubleshooting:**
- If you get "php is not recognized", make sure PHP is in your PATH
- If database connection fails, verify MySQL is running and credentials are correct
- Check that port 8000 is not being used by another application

