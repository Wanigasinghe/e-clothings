# OceanWear - E-commerce Clothing Website

A modern, responsive e-commerce website built with PHP, MySQL, HTML, and CSS featuring a deep ocean blue design theme.

## Features

### Customer Features
- **Product Browsing**: Dynamic product catalog with filtering and search
- **Shopping Cart**: Add, remove, and modify cart items
- **User Authentication**: Registration, login, and profile management
- **Checkout Process**: Complete checkout with payment options
- **Order Management**: View order history and track status

### Admin Features
- **Product Management**: Add, edit, and delete products
- **Order Management**: View and update order statuses
- **User Management**: View customer accounts and order history
- **Dashboard**: Analytics and quick actions

### Design Features
- **Modern UI**: Clean, professional design with ocean theme
- **Responsive**: Mobile-first responsive design
- **Animations**: Smooth CSS animations and micro-interactions
- **Accessibility**: Proper contrast ratios and semantic HTML

## Installation (XAMPP)

1. **Start XAMPP Services**
   - Start Apache and MySQL from XAMPP Control Panel

2. **Setup Database**
   - Open browser and go to `http://localhost/phpmyadmin`
   - Or run the installation script at `http://localhost/database/install.php`

3. **Configure Database**
   - The application is configured to use:
     - Host: localhost
     - Database: ecommerce_clothing
     - Username: root
     - Password: (empty)

4. **Access Application**
   - Frontend: `http://localhost/index.php`
   - Admin Panel: `http://localhost/admin/dashboard.php`

## Default Credentials

### Admin Account
- **Email**: admin@oceanwear.com
- **Password**: password

## File Structure

```
/
├── index.php                 # Homepage
├── config/
│   └── database.php         # Database configuration
├── includes/
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── auth/
│   ├── login.php           # User login
│   ├── register.php        # User registration
│   └── logout.php          # Logout functionality
├── products/
│   ├── index.php           # Product listing
│   └── details.php         # Product details
├── cart/
│   ├── index.php           # Shopping cart
│   ├── add.php             # Add to cart
│   ├── update.php          # Update cart
│   └── remove.php          # Remove from cart
├── checkout/
│   ├── index.php           # Checkout process
│   ├── process.php         # Order processing
│   └── success.php         # Order confirmation
├── user/
│   ├── dashboard.php       # User dashboard
│   ├── orders.php          # Order history
│   └── profile.php         # Profile management
├── admin/
│   ├── dashboard.php       # Admin dashboard
│   ├── products.php        # Product management
│   ├── orders.php          # Order management
│   ├── users.php           # User management
│   └── includes/           # Admin includes
├── css/
│   ├── style.css           # Main styles
│   └── animations.css      # Animation styles
├── js/
│   ├── main.js             # Main JavaScript
│   └── cart.js             # Cart functionality
└── database/
    ├── schema.sql          # Database schema
    └── install.php         # Installation script
```

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Fonts**: Inter (Google Fonts)
- **Icons**: Font Awesome 6
- **Images**: Pexels stock photos

## Color Palette (Deep Ocean Blue)

- **Primary**: #0D1B2A (Deep Navy)
- **Secondary**: #1B263B (Dark Blue)
- **Accent**: #415A77 (Medium Blue)
- **Light**: #778DA9 (Light Blue)
- **Neutral**: #E0E1DD (Light Gray)

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Security Features

- Password hashing with PHP password_hash()
- SQL injection prevention with prepared statements
- XSS protection with htmlspecialchars()
- Session management for authentication
- Admin role verification

## Development Notes

This is a practice project designed for local XAMPP development. For production use, additional security measures and optimizations would be required.