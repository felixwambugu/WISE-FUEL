WISE FUEL - Transport Fuel and Expense Management System
========================================================

TECHNOLOGIES
- HTML5 and CSS3: page structure and responsive design
- JavaScript: live fuel cost preview and table search
- PHP 8+: server-side processing and application logic
- MySQL: persistent data storage
- XAMPP: local Apache/PHP/MySQL development environment

INSTALLATION WITH XAMPP (Windows)
1. Install and open XAMPP.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Copy the complete 'wise_fuel' folder into: C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin in your browser.
5. Choose Import, select database.sql from this folder, then click Import/Go.
   (The SQL file creates the wise_fuel database and all required tables.)
6. If your MySQL username/password differs from the XAMPP defaults, edit config.php.
   Default XAMPP settings are host=localhost, database=wise_fuel, user=root, password blank.
7. Open http://localhost/wise_fuel/register.php and create your account.
8. Sign in at http://localhost/wise_fuel/login.php.

SUGGESTED DEMONSTRATION
1. Register an account.
2. Add a vehicle, for example KDA 123A, Toyota Hiace.
3. Add a fuel record: 60 litres at KSh 226 per litre.
   Expected fuel total: 60 x 226 = KSh 13,560.
4. Add an expense such as servicing or repair.
5. Open Dashboard and Reports to review the totals.

IMPORTANT PROJECT NOTES
- This is a working academic starter application. Use fictional/sample data for your demonstration.
- The system currently supports registration/login, vehicle create/read/update/delete,
  fuel create/read/delete, expense create/read/delete, dashboard summaries and date-filtered reports.
- Fuel and expense records are linked to vehicles. A vehicle with linked transactions cannot be deleted.
- Fuel efficiency is not automatically calculated because reliable efficiency measurement requires
  consistent odometer readings and a defined full-tank or fuel-consumption method.
- For production deployment, add HTTPS, stronger role/permission management, audit logs,
  backups, rate limiting, and further validation. Do not deploy with default database credentials.
- JavaScript is not Java. This project uses JavaScript for browser-side interaction and PHP
  for server-side logic, consistent with the technology stack in the proposal.
