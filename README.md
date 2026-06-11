# UnMedDonNGO 🏥💊

A reliable, secure, and user-friendly online system that facilitates the donation, collection, and redistribution of unused medicines.

## Project Overview

UnMedDonNGO is an innovative platform designed to bridge the gap between unused medicines and those in need. The system streamlines the process of medicine donation, collection, and redistribution, ensuring that valuable pharmaceutical resources don't go to waste while maintaining safety and regulatory compliance.

## Key Features

- **User Registration & Authentication**: Secure login system for donors and NGOs
- **Medicine Donation Management**: Easy-to-use interface for registering and tracking medicine donations
- **NGO Management**: Dedicated portal for NGOs to manage requests and distributions
- **Admin Dashboard**: Comprehensive administration panel for system oversight and approval workflows
- **User Records**: Track donation and collection history
- **Approval System**: Multi-level verification process for donations and requests
- **Session Management**: Secure user session handling

## Technology Stack

- **Backend**: PHP (93.7%)
- **Frontend**: HTML/CSS (5.6% Hack + 0.7% CSS)
- **Database**: MySQL/SQL
- **Dependencies**: Composer for package management

## Project Structure

```
UnMedDonNGO/
├── index.php                 # Main landing page
├── Userlog.php              # User login functionality
├── Ngolog.php               # NGO login functionality
├── Adminlog.php             # Admin login functionality
├── UserPage.php             # User dashboard
├── NgoPage.php              # NGO dashboard
├── admin.php                # Admin dashboard
├── Approval.php             # Approval system
├── URecords.php             # User records
├── NgoRecords.php           # NGO records
├── ngorequest.php           # NGO request handling
├── ngoreq.php               # NGO request management
├── activate.php             # Account activation
├── recover_email.php        # Password recovery
├── reset.php                # Password reset
├── dbcon.php                # Database connection
├── Session_files.php        # Session management
├── load.php                 # Data loading utilities
├── load_data.php            # Data loading functions
├── details.php              # Details page
├── details1.php             # Additional details
├── medicine1.sql            # Database schema
├── composer.json            # PHP dependencies
├── adpage.css               # Admin page styling
└── UnMedDonNGO.pdf          # Project documentation
```

## Getting Started

### Prerequisites

- PHP 7.0 or higher
- MySQL/MariaDB
- Composer
- Web server (Apache/Nginx)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/08poonam/UnMedDonNGO.git
   cd UnMedDonNGO
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure database connection**
   - Update `dbcon.php` with your database credentials
   - Import `medicine1.sql` into your MySQL database

4. **Set up web server**
   - Point your web server to the project root
   - Ensure proper file permissions

5. **Access the application**
   - Open your browser and navigate to the application URL

## User Roles

### Donor (User)
- Register and create an account
- Donate unused medicines
- Track donation history
- View approved requests

### NGO
- Register organization details
- Submit medicine requests
- View collection history
- Receive approved donations

### Admin
- Approve/reject donations and requests
- Manage user and NGO accounts
- View system statistics
- Oversee all platform activities

## Core Functionality

### Authentication System
- Secure user, NGO, and admin login
- Email-based password recovery
- Account activation system
- Session management

### Donation Flow
1. Donor registers medicine donation
2. System validates donation details
3. Admin reviews and approves
4. NGO receives notification
5. Collection and redistribution process

### Request Management
- NGOs submit medicine requests
- Admin verification process
- Matching with available donations
- Delivery coordination

## Security Features

- Secure password handling
- Session-based authentication
- Input validation and sanitization
- Database connection security
- Admin approval workflows

## Database Schema

The system uses a comprehensive MySQL database structure defined in `medicine1.sql` that includes tables for:
- User accounts
- NGO organizations
- Medicine inventory
- Donation records
- Request tracking
- Approval logs

## Files Description

| File | Purpose |
|------|---------|
| `Userlog.php` | User login and authentication |
| `Ngolog.php` | NGO login and authentication |
| `Adminlog.php` | Admin login and authentication |
| `UserPage.php` | User dashboard and operations |
| `NgoPage.php` | NGO dashboard and operations |
| `Approval.php` | Donation/request approval system |
| `ngorequest.php` | NGO request submission |
| `dbcon.php` | Database connection configuration |
| `Session_files.php` | Session initialization |

## Contributing

We welcome contributions to improve the platform! Please feel free to:
- Report bugs
- Suggest features
- Submit pull requests
- Improve documentation

## Future Enhancements

- Mobile application development
- Advanced analytics dashboard
- Email notification system
- Integration with medical authorities
- Real-time tracking
- Improved UI/UX

## License

This project is currently unlicensed. Please contact the owner for licensing information.

## Support

For issues, questions, or suggestions, please:
- Open an issue on GitHub
- Contact the project maintainer

## Project Status

This is an active project in development. The repository was created 45 days ago and is continuously being improved.

## Acknowledgments

Special thanks to all contributors and partners working towards making medicine donation accessible and efficient.

---

**Project Created by**: [08poonam](https://github.com/08poonam)  
**Repository**: [UnMedDonNGO](https://github.com/08poonam/UnMedDonNGO)
