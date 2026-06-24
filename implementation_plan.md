# Goal: Laravel HOMS Implementation Plan

This document outlines the design and development plan to build a production-ready **Hotel Operations Management System (HOMS)** in PHP/Laravel. It details a modular monolith architecture, a unified SQLite schema covering all 22 modules, a modern futuristic UI utilizing HTMX and Alpine.js, and a roadmap for development.

---

## 1. Project Overview
The Hotel Operations Management System (HOMS) is an integrated, role-based, workflow-driven platform designed to centralize hotel administration and services. It provides:
1. **Front Office Operations**: Reservations, check-in, check-out, room assignments, and guest profiles.
2. **Housekeeping Operations**: Task assignments, cleaning cycles, room inspections, maintenance, and lost & found tracking.
3. **Food & Beverage (F&B) Operations**: Point-of-Sale (POS) order processing, room service, menu curation, recipe cost calculations, and inventory audits.
4. **Owner Analytics & Approvals**: Real-time KPI dashboard, executive reports, custom override requests (e.g., discounts, adjustments), and staff administration.
5. **Operational Workflows**: Automatic room status updates, SLA notifications, incident tracking, and internal shift coordination.

---

## 2. User Roles & Permissions
The system enforces Role-Based Access Control (RBAC) across four primary roles:
- **Owner (Admin)**: Full CRUD on all data, logs, settings, user accounts, and approvals.
- **Front Office**: Manage guest bookings, check-in/check-out, guest folios, and incident reporting.
- **Housekeeping**: View cleaning task board, transition task states, report room damages/maintenance issues, and log lost/found items.
- **F&B Staff**: Full restaurant orders workflow, menu management, and inventory stock tracking.

---

## 3. System Architecture Design
The backend is structured as a **Modular Monolith** using Laravel 11. It leverages Laravel's native tools:
- **Service Layer**: Housekeeping task assignment, guest folio generation, and notification handling are encapsulated in dedicated service classes.
- **Event-Driven Workflows**: Laravel events/listeners are triggered upon check-in/check-out to automate status transitions.
- **Frontend Integration**: Using **HTMX** for smooth dynamic page swaps (replacing standard React SPA complexity) and **Alpine.js** for micro-interactions (e.g., modal states, sidebar states, dropdowns).
- **Styling**: Tailwind CSS combined with custom glassmorphism style rules from `theme.css`.
- **Database**: SQLite as the local default (compatible with MySQL/PostgreSQL migrations).

---

## 4. Database Design (SQLite Schema)

Below is the database table configuration for the 22 modules:

```mermaid
erDiagram
    users {
        bigint id PK
        string username
        string email
        string password
        string role
        string phone
        string avatar
        timestamp created_at
        timestamp updated_at
    }
    departments {
        bigint id PK
        string name
        string description
        boolean is_active
    }
    employees {
        bigint id PK
        bigint user_id FK
        bigint department_id FK
        string position
        date hire_date
        string status
    }
    shifts {
        bigint id PK
        string name
        time start_time
        time end_time
        string department
        boolean is_active
    }
    attendances {
        bigint id PK
        bigint employee_id FK
        bigint shift_id FK
        date date
        time clock_in
        time clock_out
        string status
    }
    guests {
        bigint id PK
        string first_name
        string last_name
        string email
        string phone
        string id_type
        string id_number
        string nationality
        string address
        string vip_status
        text notes
    }
    guest_preferences {
        bigint id PK
        bigint guest_id FK
        string preference_type
        string value
    }
    room_types {
        bigint id PK
        string name
        text description
        decimal base_price
        integer max_occupancy
    }
    rooms {
        bigint id PK
        string number
        integer floor
        bigint room_type_id FK
        string status
        text amenities
        text notes
    }
    reservations {
        bigint id PK
        bigint guest_id FK
        bigint room_type_id FK
        bigint room_id FK
        date check_in_date
        date check_out_date
        integer num_guests
        string status
        text special_requests
        decimal total_amount
    }
    checkins {
        bigint id PK
        bigint reservation_id FK
        bigint guest_id FK
        bigint room_id FK
        bigint checked_in_by_id FK
        timestamp check_in_time
        text notes
    }
    checkouts {
        bigint id PK
        bigint checkin_id FK
        bigint checked_out_by_id FK
        timestamp check_out_time
        text notes
    }
    invoices {
        bigint id PK
        bigint guest_id FK
        bigint reservation_id FK
        string invoice_number
        string status
        decimal subtotal
        decimal tax
        decimal discount
        decimal total
        text notes
    }
    invoice_items {
        bigint id PK
        bigint invoice_id FK
        string description
        integer quantity
        decimal unit_price
        decimal total
    }
    payments {
        bigint id PK
        bigint invoice_id FK
        decimal amount
        string method
        string reference
        timestamp paid_at
    }
    cleaning_tasks {
        bigint id PK
        bigint room_id FK
        bigint assigned_to_id FK
        string status
        string priority
        date scheduled_date
        timestamp completed_at
        text notes
    }
    room_inspections {
        bigint id PK
        bigint room_id FK
        bigint cleaning_task_id FK
        bigint inspected_by_id FK
        string result
        text checklist
        text notes
        timestamp inspected_at
    }
    lost_found_items {
        bigint id PK
        string item_name
        text description
        string found_location
        bigint found_by_id FK
        date found_date
        bigint claimed_by_id FK
        string status
        string storage_location
    }
    maintenance_requests {
        bigint id PK
        bigint room_id FK
        bigint reported_by_id FK
        bigint assigned_to_id FK
        string category
        text description
        string priority
        string status
        decimal estimated_cost
        text resolution_notes
    }
    fnb_outlets {
        bigint id PK
        string name
    }
    menu_categories {
        bigint id PK
        bigint outlet_id FK
        string name
        text description
        integer display_order
    }
    menu_items {
        bigint id PK
        bigint category_id FK
        string name
        text description
        decimal price
        decimal cost_price
        boolean is_available
        string image
    }
    recipes {
        bigint id PK
        bigint menu_item_id FK
        decimal yield_quantity
    }
    inventory_items {
        bigint id PK
        string name
        string category
        string unit
        decimal current_stock
        decimal minimum_stock
        decimal cost_per_unit
    }
    recipe_ingredients {
        bigint id PK
        bigint recipe_id FK
        bigint inventory_item_id FK
        decimal quantity
    }
    orders {
        bigint id PK
        string order_type
        bigint room_id FK
        bigint guest_id FK
        string table_number
        string status
        decimal total
        text notes
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint menu_item_id FK
        integer quantity
        decimal unit_price
        decimal subtotal
        text special_instructions
    }
    inventory_transactions {
        bigint id PK
        bigint item_id FK
        string transaction_type
        decimal quantity
        string reference
        text notes
    }
    approval_requests {
        bigint id PK
        string request_type
        bigint requested_by_id FK
        bigint approved_by_id FK
        string status
        decimal amount
        text reason
        text response_note
        timestamp responded_at
        string reference
    }
    incidents {
        bigint id PK
        string incident_type
        bigint reported_by_id FK
        bigint assigned_to_id FK
        bigint room_id FK
        bigint guest_id FK
        text description
        string severity
        string status
        text resolution_notes
    }
    notifications {
        bigint id PK
        bigint recipient_id FK
        string title
        text message
        string notif_type
        boolean is_read
        string reference
    }
    audit_logs {
        bigint id PK
        bigint user_id FK
        string action
        text details
        timestamp created_at
    }

    users ||--o{ employees : has
    departments ||--o{ employees : has
    employees ||--o{ attendances : records
    shifts ||--o{ attendances : applies_to
    guests ||--o{ guest_preferences : has
    room_types ||--o{ rooms : categorizes
    room_types ||--o{ reservations : books
    rooms ||--o{ reservations : assigns
    guests ||--o{ reservations : makes
    reservations ||--|| checkins : initiates
    checkins ||--|| checkouts : terminates
    invoices ||--o{ invoice_items : has
    invoices ||--o{ payments : clears
    rooms ||--o{ cleaning_tasks : targets
    cleaning_tasks ||--|| room_inspections : triggers
    rooms ||--o{ lost_found_items : logs
    rooms ||--o{ maintenance_requests : logs
    fnb_outlets ||--o{ menu_categories : has
    menu_categories ||--o{ menu_items : has
    menu_items ||--|| recipes : details
    recipes ||--o{ recipe_ingredients : lists
    inventory_items ||--o{ recipe_ingredients : component
    orders ||--o{ order_items : has
    menu_items ||--o{ order_items : ordered
    inventory_items ||--o{ inventory_transactions : log
    users ||--o{ approval_requests : requests
    rooms ||--o{ incidents : inside
    users ||--o{ notifications : receives
    users ||--o{ audit_logs : performs
```

---

## 5. UI/UX Design Approach
We will construct a **Futuristic UI Dashboard** using:
- **Colors**: Sleek dark mode (radial gradients, slate background) with vibrant accents (indigo, purple, cyan glow). Smooth light mode transition.
- **Glassmorphism**: Panels and cards feature subtle background opacity, blur filters, and white borders (`glass-panel` and `glass-card`).
- **Dynamic Routing (HTMX)**: Main layout maintains state (like current role and dark mode toggles) while fetching sub-views in real-time when tabs are clicked.
- **Active Navigation Indicator**: A tiny indicator bar highlighting the currently active tab.
- **Interactive Role Switcher**: A dropdown menu allowing users to switch departments instantly to view different aspects of the hotel.

---

## 6. Folder Structure

```text
hotel_php/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── FrontOfficeController.php
│   │       ├── HousekeepingController.php
│   │       ├── FnBController.php
│   │       ├── OwnerController.php
│   │       └── DashboardController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Room.php
│   │   ├── Reservation.php
│   │   ├── CheckIn.php
│   │   ├── CleaningTask.php
│   │   ├── MenuItem.php
│   │   ├── Order.php
│   │   ├── ApprovalRequest.php
│   │   └── ... (other models)
│   └── Services/
│       ├── FolioService.php
│       └── HousekeepingService.php
├── config/
├── database/
│   ├── migrations/
│   │   └── 2026_06_23_000000_create_homs_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   ├── css/
│   │   └── theme.css
│   └── js/
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── frontoffice/
│       │   ├── dashboard.blade.php
│       │   ├── reservations.blade.php
│       │   └── checkout_modal.blade.php
│       ├── housekeeping/
│       │   ├── dashboard.blade.php
│       │   └── tasks.blade.php
│       ├── fnb/
│       │   ├── dashboard.blade.php
│       │   └── pos.blade.php
│       ├── owner/
│       │   ├── dashboard.blade.php
│       │   └── approvals.blade.php
│       └── shared/
│           └── notifications.blade.php
├── routes/
│   └── web.php
├── .env
├── composer.json
└── artisan
```

---

## 7. Proposed Changes

### [Component Name] Backend Scaffolding & Setup
Setup new Laravel application in `hotel_php` using Composer.

#### [NEW] [hotel_php/composer.json](file:///home/schmebullock/Projects/python/hotel_php/composer.json)
Initialize standard Laravel dependencies.

#### [NEW] [hotel_php/database/migrations/2026_06_23_000000_create_homs_tables.php](file:///home/schmebullock/Projects/python/hotel_php/database/migrations/2026_06_23_000000_create_homs_tables.php)
Define migration for the 22 core tables.

#### [NEW] [hotel_php/database/seeders/DatabaseSeeder.php](file:///home/schmebullock/Projects/python/hotel_php/database/seeders/DatabaseSeeder.php)
Seed robust, realistic dataset including guest bookings, menus, stock status, cleaning schedule, and approval logs.

### [Component Name] Models & Service Logic
Implement Eloquent relations and operational hooks (e.g., room status updates).

#### [NEW] [hotel_php/app/Models/User.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/User.php)
#### [NEW] [hotel_php/app/Models/Room.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/Room.php)
#### [NEW] [hotel_php/app/Models/Reservation.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/Reservation.php)
#### [NEW] [hotel_php/app/Models/CheckIn.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/CheckIn.php)
#### [NEW] [hotel_php/app/Models/CleaningTask.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/CleaningTask.php)
#### [NEW] [hotel_php/app/Models/MenuItem.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/MenuItem.php)
#### [NEW] [hotel_php/app/Models/Order.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/Order.php)
#### [NEW] [hotel_php/app/Models/ApprovalRequest.php](file:///home/schmebullock/Projects/python/hotel_php/app/Models/ApprovalRequest.php)

### [Component Name] Blade & HTMX Views
Implement dynamic frontend controllers and views.

#### [NEW] [hotel_php/resources/views/layouts/app.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/layouts/app.blade.php)
Global HTML scaffolding containing Alpine.js role variables, top-bar dashboard, dark/light theme filters, and sidebar links.

#### [NEW] [hotel_php/resources/views/frontoffice/dashboard.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/frontoffice/dashboard.blade.php)
#### [NEW] [hotel_php/resources/views/frontoffice/reservations.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/frontoffice/reservations.blade.php)
#### [NEW] [hotel_php/resources/views/housekeeping/dashboard.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/housekeeping/dashboard.blade.php)
#### [NEW] [hotel_php/resources/views/housekeeping/tasks.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/housekeeping/tasks.blade.php)
#### [NEW] [hotel_php/resources/views/fnb/dashboard.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/fnb/dashboard.blade.php)
#### [NEW] [hotel_php/resources/views/fnb/pos.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/fnb/pos.blade.php)
#### [NEW] [hotel_php/resources/views/owner/dashboard.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/owner/dashboard.blade.php)
#### [NEW] [hotel_php/resources/views/owner/approvals.blade.php](file:///home/schmebullock/Projects/python/hotel_php/resources/views/owner/approvals.blade.php)

---

## 8. Development Roadmap (Roadmap)
- **Step 1: Scaffolding Setup**: Run Laravel create-project, configure SQLite, import custom stylesheet `theme.css` to `public/css/theme.css`.
- **Step 2: Database Migration & Seeding**: Generate single migration class containing the 22 schemas, write DatabaseSeeder to populate records.
- **Step 3: Core Models & Business Services**: Setup Eloquent classes, implement methods for room state transitioning (Available -> Occupied -> Dirty -> Cleaning -> Inspected -> Ready).
- **Step 4: Layout & Dashboard Routing**: Develop `app.blade.php` layout with Alpine.js controls, configure `routes/web.php` for HTMX-based partial swaps.
- **Step 5: Operational Dashboards**: Implement check-in/check-out buttons, housekeeping task management cards (drag-and-drop or state action buttons), and F&B order placement screen.
- **Step 6: Approvals & Analytics**: Setup request submission for discounts and a dedicated owner panel with charts/metrics for approvals.

---

## 9. Verification Plan

### Automated Verification
- Run database migrations: `php artisan migrate`
- Seed database: `php artisan db:seed`
- Launch development server: `php artisan serve`

### Manual/Visual Verification
- Switch user roles using the dropdown. Ensure sidebar buttons dynamically filter and load corresponding templates via HTMX without refreshing the full page.
- Test operational flows:
  1. Add a reservation.
  2. Check-in guest (room status should change to 'Occupied').
  3. Place a restaurant F&B order for the room (total charges should accumulate in folio).
  4. Perform check-out (room state changes to 'Dirty', a new housekeeping cleaning task is generated).
  5. Go to Housekeeping dashboard, click "Start Cleaning" (room changes to 'Cleaning'), then "Complete" (room changes to 'Inspected' / 'Ready').
  6. Request a discount or special adjustment from the POS terminal, verify it goes to the "Approvals" inbox of the Owner. As Owner, approve/reject it and verify that changes are applied to the billing.
