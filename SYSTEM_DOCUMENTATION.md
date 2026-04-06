# PECO ERP System - Complete Documentation

## System Overview
This is a comprehensive Enterprise Resource Planning (ERP) system built on CodeIgniter framework, specifically designed for utility/power company operations. The system manages 50+ modules covering customer management, billing, human resources, payroll, inventory, and operations.

## Architecture
- **Framework**: CodeIgniter (PHP MVC)
- **Database**: Dual database setup (Main ERP + Audit)
- **Libraries**: Datatables, DOMPDF/FPDF, Excel, EscPos
- **Authentication**: Session-based with role-based access control

---

## Module Functions & Features

### 1. Customer & Billing Management

#### CAD (Customer Application Development)
**Primary Functions:**
- New customer connection applications
- Requirements management and tracking
- Installation team assignment
- Proposal generation and finalization
- Customer charge calculation

**Key Features:**
- Online application support
- Document requirements tracking
- Installation scheduling
- Proposal approval workflow
- Customer charge matrix
- Application status tracking

**User Functions:**
- Submit new connection applications
- Track application progress
- Upload required documents
- View installation schedules
- Generate proposals

#### Billing Module
**Primary Functions:**
- Customer billing generation
- Rate management and configuration
- Payment tracking and reconciliation
- Accounts receivable management

**Key Features:**
- Multi-meter customer support
- Rate class management
- Billing computation with maintenance charges
- Payment application tracking
- Billing history and AR aging
- PDF bill generation (multiple formats)

**User Functions:**
- Generate customer bills
- Apply payments to accounts
- View billing history
- Manage rate structures
- Process billing adjustments

#### AR (Accounts Receivable)
**Primary Functions:**
- Payment collection management
- Customer account reconciliation
- Billing inquiry handling

**Key Features:**
- Payment tracking
- Account aging reports
- Collection management
- Payment history

**User Functions:**
- Process customer payments
- Generate collection reports
- Handle billing inquiries
- Manage customer accounts

### 2. Human Resources & Payroll

#### HRIS (Human Resources Information System)
**Primary Functions:**
- Employee records management
- Attendance tracking and monitoring
- Leave management and approval
- Work schedule configuration

**Key Features:**
- Employee list with photos
- Biometric integration
- Leave credit calculation
- Attendance tracking with tardiness computation
- Employee team management
- Premium/allowance tracking

**User Functions:**
- Manage employee records
- Track attendance and leaves
- Configure work schedules
- Process leave requests
- Generate HR reports

#### Payroll Module
**Primary Functions:**
- Payroll processing and calculation
- Payslip generation and distribution
- Tax and contribution management
- Employee classification handling

**Key Features:**
- Multi-class employee payroll
- Earnings and deductions matrix
- Tax table management
- Payslip email distribution
- Overtime and contribution reports
- Dependent count tracking

**User Functions:**
- Process employee payroll
- Generate payslips
- Manage tax calculations
- Handle overtime payments
- Generate payroll reports

#### Request Module
**Primary Functions:**
- Leave request processing
- Approval workflow management
- Leave credit tracking

**Key Features:**
- Leave request submission
- Manager approval workflow
- Credit deduction automation
- Leave history tracking

**User Functions:**
- Submit leave requests
- Approve/reject requests
- Track leave balances
- View leave history

### 3. Operations & Meter Management

#### MRD (Meter Reading Data)
**Primary Functions:**
- Meter reading schedule management
- Reading entry and validation
- Consumption analysis
- Recheck process handling

**Key Features:**
- Reading scheduling
- Mobile reading entry
- Consumption validation
- GDLB (Geographic Data Lot Book) management
- Meter tagging and assignment
- Reading history tracking

**User Functions:**
- Schedule meter readings
- Enter meter readings
- Validate consumption data
- Process recheck requests
- Generate reading reports

#### Inspection Module
**Primary Functions:**
- Equipment inspection management
- GDR (Geographical Data Recording) processing
- Survey management
- Installation setup

**Key Features:**
- Equipment inspection tracking
- GDR payment processing
- Survey data management
- SPS (Solar Panel System) templates
- Installation team coordination

**User Functions:**
- Schedule inspections
- Record inspection results
- Process GDR payments
- Manage survey data
- Coordinate installations

#### CNC Module
**Primary Functions:**
- Meter connection management
- Connection operations tracking

**Key Features:**
- Connection scheduling
- Connection status tracking
- Field operations management

**User Functions:**
- Schedule connections
- Track connection status
- Manage field operations

### 4. Inventory & Procurement

#### Inventory Module
**Primary Functions:**
- Stock management and tracking
- Product catalog management
- Supplier relationship management

**Key Features:**
- Product and stock tracking
- Supplier management with contact info
- Stock in/out transactions
- Barcode generation and tracking
- Stock initialization
- Inventory reports

**User Functions:**
- Manage product catalog
- Track stock levels
- Process stock transactions
- Generate inventory reports
- Manage suppliers

#### Purchasing Module
**Primary Functions:**
- Supplier management
- Procurement tracking
- Purchase order processing

**Key Features:**
- Supplier database
- Purchase order management
- Procurement tracking

**User Functions:**
- Manage suppliers
- Create purchase orders
- Track procurement status

### 5. Financial & Budget Management

#### BOS (Budget Operations System)
**Primary Functions:**
- Budget creation and management
- Expense tracking and monitoring
- Ledger management
- Budget approval workflow

**Key Features:**
- Budget submission and approval
- Expense tracking
- Ledger updates
- Budget deductions/additions
- Financial reporting

**User Functions:**
- Create budget proposals
- Track expenses
- Approve budget requests
- Generate financial reports
- Manage budget allocations

#### Billing Rates Module
**Primary Functions:**
- Rate structure management
- Rate approval workflow
- Billing computation configuration

**Key Features:**
- Rate class definition
- Rate approval process
- Billing computation rules

**User Functions:**
- Define rate structures
- Approve rate changes
- Configure billing rules

### 6. Customer Relationship & Support

#### CRM (Customer Relationship Management)
**Primary Functions:**
- Customer ticket management
- Issue tracking and resolution
- Service request handling

**Key Features:**
- Ticket management system
- Customer issue tracking
- Service request processing
- Customer communication

**User Functions:**
- Create customer tickets
- Track issue resolution
- Process service requests
- Manage customer communications

#### Legal Module
**Primary Functions:**
- Legal document management
- Legal case tracking

**Key Features:**
- Document management
- Case tracking
- Legal process management

**User Functions:**
- Manage legal documents
- Track legal cases
- Process legal requirements

### 7. System Administration

#### Admin Module
**Primary Functions:**
- System dashboard management
- User access control
- Module navigation configuration
- System monitoring

**Key Features:**
- Centralized dashboard
- User access management
- Module configuration
- System monitoring tools

**User Functions:**
- Monitor system performance
- Manage user access
- Configure modules
- View system reports

#### Settings Module
**Primary Functions:**
- Module management
- User management
- Role and access configuration
- System configuration

**Key Features:**
- Module activation/deactivation
- User role management
- Access control configuration
- System parameters

**User Functions:**
- Configure system settings
- Manage user roles
- Control module access
- Set system parameters

---

## User Role Structure

### Role-Based Access Control
- **Super Admin**: Full system access and configuration
- **Admin**: Module administration and user management
- **Manager**: Department-level access and approval authority
- **Supervisor**: Team-level access and operational control
- **Employee**: Basic operational access
- **Guest**: Limited read-only access

### Permission Matrix
- **Module Access**: Controlled via `prime_system_users_roles_matrix`
- **Operation Permissions**: Create, Read, Update, Delete per module
- **Approval Authority**: Workflow-based approval permissions
- **Data Visibility**: Department/team-based data access

### User Functions by Role
- **System Configuration**: Super Admin only
- **User Management**: Admin and above
- **Data Entry**: Employee and above
- **Approval Workflows**: Supervisor and above
- **Reporting**: Manager and above

---

## System Workflows

### Customer Connection Workflow
```
Application Entry (CAD) → Requirements Check → Assessment → 
Inspection Scheduling → Equipment Installation → 
Account Setup (Billing) → Service Activation
```

### Billing & Payment Workflow
```
Meter Reading (MRD) → Consumption Analysis → 
Bill Generation (Billing) → Customer Notification → 
Payment Collection (AR) → Account Reconciliation
```

### Payroll Processing Workflow
```
Attendance Data (HRIS) → Leave Processing → 
Overtime Calculation → Payroll Computation → 
Payslip Generation → Distribution
```

### Budget Management Workflow
```
Budget Submission (BOS) → Approval Process → 
Expense Tracking → Ledger Updates → 
Audit Trail (Audit) → Financial Reporting
```

### Leave Management Workflow
```
Leave Request (Request) → Manager Approval → 
Credit Deduction (HRIS) → Leave History Update → 
Attendance Adjustment
```

---

## Database Structure

### Core System Tables
- `prime_system_users`: User accounts and authentication
- `prime_system_users_roles`: Role definitions
- `prime_system_users_roles_matrix`: User-role assignments
- `prime_module_navigations_main`: Module navigation structure
- `prime_module_users_logs`: User access logging

### Business Domain Tables
- **Customer Domain**: `customer_*`, `application_*`, `billing_*`
- **Employee Domain**: `employee_*`, `payroll_*`, `attendance_*`
- **Operations Domain**: `meter_*`, `reading_*`, `inspection_*`
- **Financial Domain**: `budget_*`, `transaction_*`, `audit_*`
- **Inventory Domain**: `inventory_*`, `supplier_*`, `stock_*`

### Audit Database
- Separate database for transaction auditing
- Complete audit trail for all business transactions
- Approval workflow tracking
- Data change history

---

## Integration Points

### Module Interconnections
- **CAD ↔ Inspection ↔ Billing**: Customer connection to service activation
- **HRIS ↔ Payroll**: Employee data to payroll processing
- **MRD ↔ Billing**: Meter readings to bill generation
- **BOS ↔ Audit**: Budget operations to audit trail
- **Inventory ↔ Purchasing**: Stock management to procurement

### External Integrations
- **Biometric Systems**: HRIS attendance tracking
- **Payment Gateways**: Billing payment processing
- **Email Systems**: Notification and document distribution
- **Printing Systems**: Receipt and document printing
- **Mobile Applications**: Field data entry and reading

---

## Security Features

### Authentication & Authorization
- Session-based authentication
- Role-based access control
- Module-level permissions
- Operation-level restrictions

### Data Security
- Database transaction management
- Audit trail logging
- Data validation and sanitization
- Secure session handling

### System Security
- User login attempt tracking
- Account locking mechanisms
- Password encryption
- Session timeout management

---

## Reporting & Analytics

### Standard Reports
- **Financial**: Budget reports, expense tracking, billing summaries
- **HR**: Payroll reports, attendance summaries, leave reports
- **Operations**: Meter reading reports, inspection summaries
- **Customer**: Billing history, payment tracking, service reports

### Dashboard Analytics
- Real-time system monitoring
- Key performance indicators
- Module usage statistics
- User activity tracking

---

## System Maintenance

### Regular Maintenance Tasks
- Database backup and optimization
- Session cleanup
- Log file management
- System performance monitoring

### Update Procedures
- Module updates and patches
- Database schema updates
- Configuration changes
- User access reviews

This documentation provides a comprehensive overview of the PECO ERP system's functionality, user roles, workflows, and technical architecture.