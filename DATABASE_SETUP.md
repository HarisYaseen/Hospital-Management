# HMS Database Setup Instructions

## Quick Setup Guide

Since you created a new HMS database but don't have a backup to import, follow these steps to populate your database with all necessary tables:

### Method 1: Using PHP Setup Script (RECOMMENDED)

1. **Run the setup script:**
   - Open your web browser
   - Navigate to: `http://localhost/hms/setup_database.php`
   - The script will automatically create all tables and insert default users

2. **Expected Output:**
   ```
   ✓ Database created/verified
   ✓ Tables created: 15+
   ✓ User 'admin' created
   ✓ User 'pharmacy' created
   ✓ User 'lab' created
   ✓ User 'ot' created
   ✓ User 'xray' created
   ✓ User 'mri' created
   ✓ User 'ctscan' created
   ✓ Default settings created
   ```

3. **Login Credentials (for all users):**
   - Username: `admin` (or any of the above users)
   - Password: `12345`

### Method 2: Using phpMyAdmin Import

1. Access phpMyAdmin at `http://localhost/phpmyadmin`
2. Select the `hms` database
3. Click the "Import" tab
4. Choose the file: `d:\SAT Software Solutions\hms\sql\hms.sql`
5. Click "Go" to import
6. **Note:** This only creates the users table. You'll still need to run `setup_database.php` for other tables.

### Method 3: Using MySQL Command Line

```bash
mysql -u root -p hms < "d:\SAT Software Solutions\hms\sql\hms.sql"
```

## Database Structure

The setup script creates the following tables:

### Core Tables:
- **users** - System users and roles (admin, pharmacy, lab, ot, xray, mri, ctscan)
- **patients** - Patient records
- **doctors** - Doctor information
- **visits** - Patient visit history
- **appointments** - Scheduled appointments
- **settings** - Hospital settings

### Pharmacy Module:
- **phar_products** - Medicines/products inventory
- **phar_kit_details** - Medicine kits composition
- **phar_suppliers** - Supplier information
- **phar_purchases** - Purchase orders
- **phar_purchase_items** - Items in purchase orders
- **phar_invoices** - Pharmacy invoices
- **phar_invoice_items** - Items in invoices
- **damage_stock** - Damaged goods tracking
- **phar_supplier_ledger** - Supplier payment ledger

### Diagnostic Modules:
- **xray_reports** - X-Ray reports
- **ctscan_reports** - CT Scan reports
- **mri_reports** - MRI reports
- **echo_reports** - Echo reports
- **ot_operations** - Operation Theatre records
- **events** - Generic events log

## Default Users

All default users have the password: **12345**

| Username | Role | Purpose |
|----------|------|---------|
| admin | admin | System administrator |
| pharmacy | pharmacy | Pharmacy module access |
| lab | lab | Laboratory module access |
| ot | ot | Operation Theatre access |
| xray | xray | X-Ray module access |
| mri | mri | MRI module access |
| ctscan | ctscan | CT Scan module access |

## Troubleshooting

### If setup script shows errors:

1. **Connection Error:** Make sure MySQL/MariaDB is running
2. **Permission Error:** Ensure your MySQL user 'root' has no password or correct password
3. **Database Error:** Verify the database 'hms' exists in phpMyAdmin

### If you see "Already exists" errors:

This is normal and means the tables are already created. No action needed.

### To reset everything:

Drop the database and recreate it:
```bash
mysql -u root
> DROP DATABASE hms;
> CREATE DATABASE hms;
> EXIT;
```

Then run `setup_database.php` again.

## Next Steps

1. Login at `http://localhost/hms/public/login.php`
2. Use credentials: admin / 12345
3. Configure hospital settings
4. Add doctors and other users
5. Start using the system

---

**Note:** This setup creates a fresh database with default configuration. You may need to customize hospital settings and user roles based on your requirements.
