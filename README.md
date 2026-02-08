# PK Furniture Website

A comprehensive web application for **Pushpa Kumara Furniture**, a leading furniture manufacturer and retailer based in Embilipitiya, Sri Lanka. This project serves as a digital storefront to showcase their wholesale and retail wood products, custom furniture manufacturing services, and more.

## 🚀 Features

### Frontend (Public)
- **Home Page**: Engaging hero section, featured collections, and overview of services.
- **Product Catalog**: Dynamic listing of furniture products with category filtering.
- **Product Details**: Detailed view of individual products.
- **Services**: Showcase of manufacturing, custom woodworking, and bulk supply services.
- **About Us**: Company history, mission, and core values.
- **Contact**: Contact form and direct WhatsApp integration for customer inquiries.
- **Blog**: Section for news and updates.

### Backend (Admin Panel)
- **Dashboard**: Overview of site activity.
- **Product Management**: Add, edit, and delete furniture items.
- **Category Management**: Organize products into categories (Bedroom, Living Room, etc.).
- **Service Management**: Manage the services listed on the site.
- **Blog Management**: Create and manage blog posts.
- **Inquiry Management**: View and manage customer inquiries received via the contact form.
- **Secure Authentication**: Admin login system.

## 🛠️ Technologies Used

- **Frontend**: 
  - HTML5, CSS3 (Custom Styles)
  - JavaScript
  - [Font Awesome](https://fontawesome.com/) (Icons)
  - Google Fonts (Inter, Playfair Display)
- **Backend**: 
  - PHP (Native)
- **Database**: 
  - MySQL

## ⚙️ Installation & Setup

1.  **Clone or Download** the repository to your local machine.
2.  **Move the project folder** to your web server's root directory (e.g., `htdocs` in XAMPP).
    -   Folder name should ideally be `pk` (or update paths accordingly).
3.  **Database Setup**:
    -   Open phpMyAdmin (or your preferred MySQL client).
    -   Create a new database named `pk_furniture`.
    -   Import the `database/pk_furniture.sql` file provided in the project.
4.  **Configuration**:
    -   The database connection is configured in `includes/db_connect.php`.
    -   Default settings are:
        -   Host: `localhost`
        -   User: `root`
        -   Password: `""` (Empty)
        -   Database: `pk_furniture`
    -   Update these credentials if your local setup differs.

## 🔐 Admin Access

To access the admin panel:
1.  Navigate to `http://localhost/pk/admin` (adjust URL based on your folder name).
2.  Log in with the default credentials:
    -   **Username**: `admin`
    -   **Password**: `admin123`

> **Note**: It is recommended to change the admin password after the first login for security.

## 📂 Project Structure

```
pk/
├── admin/                 # Admin panel files
├── assets/                # CSS, JS, and Image resources
├── database/              # SQL dump file
├── includes/              # Reusable PHP components (header, footer, db_connect)
├── about.php              # About Us page
├── contact.php            # Contact page
├── index.php              # Home page
├── products.php           # Product listing
├── services.php           # Services page
└── ...
```

## 📜 License

This project is proprietary software of **PK Furniture**. All rights reserved.
