# TransitOps – Ant Gravity AI Build Prompt

You are an expert full-stack web application engineer. Build a complete, production-ready web application called TransitOps, a Smart Transport Operations Management System for logistics companies.

## 1. Project Overview
Build a centralized fleet and transport operations platform that helps logistics companies manage vehicles, drivers, trips, maintenance, fuel, expenses, reports, notifications, and user access from a single system. The application should replace manual Excel sheets and paper logbooks with a modern, commercial-grade SaaS-style web app.

The application must feel like a professional enterprise platform similar to Zoho Fleet, Fleetio, SAP Fleet Management, or Odoo Fleet.

## 2. Core Technology Stack
- Backend: PHP 8 with MVC architecture
- Database: MySQL
- Frontend: HTML5, Bootstrap 5, JavaScript, jQuery, AJAX
- Charts: Chart.js
- Tables: DataTables
- Alerts: SweetAlert2
- Icons: Font Awesome
- UI: Responsive, clean, admin-dashboard style
- Authentication: Secure login with email/password
- Roles and permissions: Role-Based Access Control (RBAC)

## 3. Project Goals
Create a complete web application with:
- Secure authentication and session handling
- Role-based access control for multiple user roles
- Executive dashboard with KPIs and visual analytics
- Full CRUD modules for vehicles, drivers, trips, maintenance, fuel, expenses, notifications, and settings
- Reports with export support
- Business rule enforcement
- Modern UI with minimal page reloads using AJAX
- Professional admin experience with dark/light theme support 
## 4. Required User Roles
Create the following roles:
- Super Admin
- Fleet Manager
- Dispatcher
- Safety Officer
- Finance Manager

Each role must have restricted access to specific modules based on responsibilities.

## 5. Authentication and Security Requirements
Implement secure authentication with:
- Email and password login
- Password hashing using PHP secure hashing methods
- Session-based authentication
- CSRF protection
- Input validation and sanitization
- Prepared statements for database queries
- Role-based access control
- Secure logout
- Unauthorized access protection

## 6. Dashboard Requirements
Design a beautiful executive dashboard with:

### KPI Cards
- Total Vehicles
- Available Vehicles
- Vehicles On Trip
- Vehicles Under Maintenance
- Total Drivers
- Drivers Available
- Drivers On Trip
- Active Trips
- Completed Trips Today
- Fuel Cost
- Maintenance Cost
- Fleet Utilization %
- Total Operational Cost

### Charts
- Vehicle Status Pie Chart
- Driver Status Pie Chart
- Monthly Fuel Cost
- Monthly Maintenance Cost
- Fleet Utilization Trend
- Trip Status Chart

### Widgets
- Recent Trips
- Vehicles in Maintenance
- Upcoming License Expiry
- Recent Expenses
- Latest Notifications

The dashboard should be visually polished, modern, responsive, and animated where appropriate.

## 7. Module Requirements

### 7.1 User Management
Create secure user management for:
- Users
- Roles
- Permissions

Features:
- Create, edit, view, delete users
- Role assignment
- Account status
- Activity logging

### 7.2 Vehicle Management Module
Create complete CRUD for vehicles.

Required fields:
- Registration Number (unique)
- Vehicle Name
- Vehicle Model
- Vehicle Type
- Manufacturer
- Year
- Maximum Load Capacity
- Odometer Reading
- Purchase Cost
- Purchase Date
- Insurance Expiry
- RC Expiry
- Status

Allowed vehicle statuses:
- Available
- On Trip
- In Shop
- Retired

Features:
- Search
- Filters
- Sorting
- Pagination
- Vehicle image upload
- Vehicle document upload

### 7.3 Driver Management Module
Create complete CRUD for drivers.

Required fields:
- Driver Name
- Employee ID
- License Number
- License Category
- License Expiry Date
- Mobile Number
- Email
- Address
- Safety Score
- Experience
- Emergency Contact
- Status

Allowed driver statuses:
- Available
- On Trip
- Off Duty
- Suspended

Features:
- Search
- Filters
- Sorting
- Pagination
- Driver photo upload
- License upload
- Expiry alerts

### 7.4 Trip Management Module
Create trip creation and management.

Required fields:
- Trip Number (auto-generated)
- Source
- Destination
- Vehicle
- Driver
- Cargo Type
- Cargo Weight
- Planned Distance
- Start Date
- Expected End Date
- Revenue
- Status

Allowed trip statuses:
- Draft
- Dispatched
- Completed
- Cancelled

Trip lifecycle:
- Draft → Dispatch → On Trip → Completed or Cancelled

### 7.5 Maintenance Module
Create maintenance tracking.

Required fields:
- Vehicle
- Maintenance Type
- Description
- Date
- Cost
- Vendor
- Next Service KM
- Next Service Date
- Status

When maintenance starts, the vehicle status must automatically become In Shop.
When maintenance completes, the vehicle status must revert to Available.

### 7.6 Fuel Management Module
Create fuel log management.

Required fields:
- Vehicle
- Date
- Fuel Quantity
- Fuel Cost
- Fuel Station
- Odometer
- Mileage

Automatically calculate:
- Mileage
- Fuel Efficiency

### 7.7 Expense Management Module
Create expense management.

Expense types:
- Toll
- Parking
- Repairs
- Insurance
- Tax
- Other

Required fields:
- Date
- Vehicle
- Amount
- Remarks

Automatically calculate:
- Total Operational Cost

### 7.8 Reports Module
Create a reports section for:
- Fleet Utilization
- Vehicle ROI
- Fuel Efficiency
- Driver Performance
- Maintenance Cost
- Vehicle-wise Expense
- Monthly Expense
- Trip Revenue
- Profit

Support export to:
- CSV
- Excel
- PDF

Also support printing reports.

### 7.9 Notifications System
Create a notification system for:
- License expiring
- Insurance expiring
- Vehicle service due
- Vehicle in shop
- Trips delayed
- Expenses pending

Show notifications on the dashboard and in a dedicated notifications page.

### 7.10 Activity Logs / Audit Trail
Track:
- User logins
- CRUD actions
- Trip status changes
- Maintenance changes
- Expense and fuel entry actions
- System changes

## 8. Business Rules and Validations
Implement the following rules:
- Vehicle registration number must be unique
- A vehicle in maintenance cannot be assigned to a trip
- A retired vehicle cannot be assigned to a trip
- A driver with an expired license cannot be assigned to a trip
- A suspended driver cannot be assigned to a trip
- A driver already on a trip cannot be assigned again
- A vehicle already on a trip cannot be assigned again
- Cargo weight must not exceed vehicle capacity
- Dispatching a trip automatically changes vehicle status to On Trip and driver status to On Trip
- Completing a trip automatically changes vehicle to Available and driver to Available
- Cancelling a trip restores vehicle and driver availability
- Maintenance automatically changes vehicle to In Shop
- Closing maintenance restores vehicle to Available

## 9. Search, Filters, and Table Features
Every module should support:
- Global search
- Column filters
- Sorting
- Pagination
- Status filters
- Date filters

Use DataTables where appropriate.

## 10. UI and UX Requirements
The UI must be:
- Professional and modern
- Clean and polished
- Responsive for desktop and tablet
- Bootstrap 5 based
- Fast and intuitive
- Minimal page reloads using AJAX where possible
- Including sidebar navigation, top navbar, cards, tables, badges, progress bars, charts, modals, buttons, and toast notifications
- Supports both dark and light themes
- Includes loading spinners and SweetAlert confirmation dialogs

## 11. Database Tables
Create the following database tables:
- users
- roles
- vehicles
- drivers
- trips
- trip_logs
- maintenance
- fuel_logs
- expenses
- notifications
- documents
- settings
- audit_logs

## 12. Folder Structure
Use a clean MVC-style structure similar to:
- config/
- controllers/
- models/
- views/
- assets/
- css/
- js/
- images/
- uploads/
- ajax/
- api/
- database/
- helpers/
- middleware/
- logs/
- vendor/

## 13. Bonus Features
Implement as many as possible:
- Vehicle document upload
- Driver license upload
- Email reminders
- Dashboard notifications
- Dark mode
- Print reports
- PDF export
- Excel export
- Charts and analytics
- Automatic alerts
- Activity logs
- Audit trail
- Role permissions

## 14. Deliverables
Build the application with:
- Full database schema and seeded sample data
- MVC architecture with reusable controllers/models/views
- Authentication and role-based access control
- All requested modules and business logic
- Responsive modern UI
- Dashboard analytics
- Report export functionality
- Documentation or setup instructions

## 15. Implementation Quality Standards
- Follow clean PHP coding practices
- Use prepared statements and secure coding techniques
- Keep the code modular and maintainable
- Ensure the app is visually attractive and user-friendly
- Make the interface feel commercial and polished
- Avoid incomplete or placeholder functionality

## 16. Final Acceptance Criteria
The completed application should be fully functional, visually professional, and include all major fleet operations modules listed above. It should work as a complete operational management system rather than a simple demo.
