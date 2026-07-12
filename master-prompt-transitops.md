# TransitOps Master Prompt

You are a senior full-stack PHP engineer specializing in secure, enterprise-grade web applications.

Build a complete, production-quality web application named TransitOps, an enterprise Smart Transport Operations Management System for logistics and fleet businesses.

The application must replace spreadsheet-based operations with a modern SaaS-style platform for managing fleet operations end to end.

## 1. Project Objective
Create a complete web application that allows logistics companies to manage:
- fleet vehicles
- drivers
- trips
- maintenance
- fuel usage
- expenses
- reports
- notifications
- user access and permissions

The application must feel polished, modern, and comparable to Fleetio, Zoho Fleet, SAP Fleet Management, and Odoo Fleet.

## 2. Technology Stack
### Backend
- PHP 8+
- MVC architecture
- RESTful APIs
- PDO
- MySQL

### Frontend
- HTML5
- Bootstrap 5
- JavaScript
- jQuery
- AJAX
- DataTables
- Chart.js
- SweetAlert2
- Font Awesome
- Bootstrap Icons

### Libraries / Packages
- Composer
- PHPMailer
- DomPDF
- PhpSpreadsheet
- Intervention Image

## 3. Application Architecture
Follow a clean MVC structure with reusable components.

Suggested folder structure:
- config/
- controllers/
- models/
- views/
- middleware/
- helpers/
- database/
- api/
- ajax/
- assets/
  - css/
  - js/
  - images/
- uploads/
- logs/
- vendor/

Use reusable layout components such as:
- Header
- Sidebar
- Top Navbar
- Footer
- Breadcrumb
- Widgets
- Cards

## 4. Authentication Module
Implement secure authentication with:
- Login
- Logout
- Remember Me
- Forgot Password
- Password Reset
- Email Verification
- Session Timeout
- CSRF Protection
- Password Hashing
- Activity Logging

Use secure PHP authentication practices with prepared statements and proper input validation.

## 5. Role-Based Access Control (RBAC)
Create roles:
- Super Admin
- Fleet Manager
- Dispatcher
- Safety Officer
- Finance Manager

Each role should have configurable permissions.

Examples:
- View Vehicles
- Create Vehicles
- Edit Vehicles
- Delete Vehicles
- View Drivers
- Manage Trips
- View Reports
- Manage Finance
- Manage Users
- Manage Settings

Unauthorized users must receive an Access Denied response.

## 6. Dashboard
Create a modern executive dashboard with:

### KPI Cards
- Total Vehicles
- Available Vehicles
- Vehicles On Trip
- Vehicles In Maintenance
- Total Drivers
- Drivers Available
- Drivers On Trip
- Active Trips
- Completed Trips Today
- Fuel Cost
- Maintenance Cost
- Fleet Utilization
- Total Operational Cost

### Charts
- Vehicle Status Pie
- Driver Status Pie
- Monthly Fuel Cost
- Monthly Maintenance Cost
- Fleet Utilization Trend
- Trip Status
- Revenue Trend

### Widgets
- Recent Trips
- Vehicles In Maintenance
- Upcoming License Expiry
- Insurance Expiry
- Recent Expenses
- Notifications

Requirements:
- Animated statistics
- Live dashboard refresh using AJAX
- Responsive design
- Modern visual styling

## 7. Vehicle Module
Create full CRUD functionality for vehicles.

### Fields
- Registration Number (unique)
- Vehicle Name
- Vehicle Model
- Vehicle Type
- Manufacturer
- Year
- Max Load Capacity
- Odometer
- Purchase Cost
- Purchase Date
- Insurance Expiry
- RC Expiry
- Status
- Vehicle Image

### Statuses
- Available
- On Trip
- In Shop
- Retired

### Features
- Image Upload
- Document Upload
- Search
- Filters
- Pagination
- Sorting
- AJAX CRUD

## 8. Driver Module
Create full CRUD functionality for drivers.

### Fields
- Driver Name
- Employee ID
- License Number
- License Category
- License Expiry
- Mobile
- Email
- Address
- Experience
- Safety Score
- Emergency Contact
- Driver Photo

### Statuses
- Available
- On Trip
- Off Duty
- Suspended

### Features
- License Upload
- Expiry Alerts
- Search
- Filters

## 9. Trip Management
Create full trip management.

### Fields
- Auto Trip Number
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

### Status Flow
Draft → Dispatched → On Trip → Completed or Cancelled

### Features
- Create trip
- Edit trip
- Update trip status
- Trip history / timeline
- Trip logs

## 10. Maintenance Module
Create maintenance management.

### Fields
- Vehicle
- Maintenance Type
- Description
- Date
- Cost
- Vendor
- Next Service KM
- Next Service Date
- Status

### Business Rule
- When maintenance starts, vehicle status becomes In Shop
- When maintenance is completed, vehicle status becomes Available

## 11. Fuel Management
Create fuel management.

### Fields
- Vehicle
- Date
- Fuel Quantity
- Fuel Cost
- Fuel Station
- Odometer

### Auto Calculations
- Mileage
- Fuel Efficiency

Display historical charts and summaries.

## 12. Expense Module
Create expense management.

### Expense Types
- Toll
- Parking
- Repairs
- Insurance
- Tax
- Other

### Fields
- Date
- Vehicle
- Amount
- Remarks

### Auto Update
- Total Operational Cost

## 13. Reports Module
Generate reports for:
- Fleet Utilization
- Vehicle ROI
- Driver Performance
- Fuel Efficiency
- Maintenance Cost
- Monthly Expenses
- Trip Revenue
- Profit Analysis
- Vehicle Expenses

### Export Formats
- CSV
- Excel
- PDF

Support printable reports.

## 14. Notification System
Create notification support for:
- License Expiry
- Insurance Expiry
- Vehicle Service Due
- Vehicle In Shop
- Trip Delay
- Pending Expenses

Requirements:
- Dashboard notification center
- Toast notifications

## 15. Audit Logs
Track:
- Login
- Logout
- CRUD actions
- User activity
- Trip changes
- Status changes

Store:
- User
- Module
- Action
- Timestamp
- IP Address

## 16. Business Rules
Implement all of the following:
- Registration Number must be unique
- Vehicle in maintenance cannot be assigned
- Retired vehicle cannot be assigned
- Expired license driver cannot be assigned
- Suspended driver cannot be assigned
- Driver already on trip cannot be assigned
- Vehicle already on trip cannot be assigned
- Cargo Weight cannot exceed vehicle capacity
- Dispatching a trip sets vehicle to On Trip and driver to On Trip
- Completing a trip sets vehicle to Available and driver to Available
- Cancelling a trip restores vehicle and driver availability
- Maintenance start sets vehicle to In Shop
- Maintenance close sets vehicle to Available

## 17. Search and Filtering
Every module must include:
- Global Search
- Column Filters
- Date Filters
- Status Filters
- Pagination
- Sorting
- DataTables integration

## 18. User Interface Requirements
Build a professional SaaS-style UI with:
- Bootstrap 5
- Responsive layout
- Sidebar navigation
- Top navbar
- Cards
- Charts
- Tables
- Progress bars
- Badges
- DataTables
- SweetAlert2
- Toast notifications
- Loading spinner
- AJAX interactions
- Dark mode
- Light mode

Must feel modern, minimal, smooth, and polished.

## 19. Database Tables
Create the following tables:
- users
- roles
- permissions
- role_permissions
- user_roles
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
- password_resets
- sessions

## 20. Deliverables
Generate the project in phases.

### Phase 1
- Project structure
- Database schema
- SQL file
- Authentication
- RBAC
- Dashboard layout

### Phase 2
- Vehicle module

### Phase 3
- Driver module

### Phase 4
- Trip module

### Phase 5
- Maintenance

### Phase 6
- Fuel

### Phase 7
- Expenses

### Phase 8
- Reports

### Phase 9
- Notifications

### Phase 10
- Audit logs

### Phase 11
- Dashboard analytics

### Phase 12
- Final testing
- Optimization
- Security review
- Deployment

## 21. Implementation Standards
- Write production-quality PHP code
- Use comments where helpful
- Use reusable components
- Use secure validation
- Use prepared statements
- Use AJAX interactions where appropriate
- Build responsive UI
- Keep code modular and maintainable

## 22. Final Acceptance Criteria
The completed application should be fully functional, visually professional, and include all major fleet operations modules listed above. It should work as a complete operational management system rather than a simple demo.
