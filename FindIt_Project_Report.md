# Academic Project Synopsis & Detailed Technical Report

---

# **FINDIT – CAMPUS LOST & FOUND NOTICE BOARD**

**A Centralized Web-Based Portal for Campus Lost and Found Management**

* **Degree Program:** Bachelor of Computer Applications (BCA) – Final Year Project
* **Technology Stack:** HTML5, CSS3, Bootstrap 5, JavaScript (ES6+), PHP 8.x, MySQL 8.x, Apache (XAMPP Server)
* **Domain:** Web Application Development / Database Management Systems (DBMS)

---

## 1. Title

**FindIt – Campus Lost & Found Notice Board**

---

## 2. Project Overview

**FindIt** is a centralized, secure web-based application designed to solve the problem of lost and misplaced items across college campuses. In educational institutions, thousands of students, faculty, and administrative staff accidentally lose personal belongings such as identification cards, wallets, mobile phones, keys, books, electronic gadgets, and bags daily. 

The traditional methods of recovering lost items—such as pinning physical paper notices, posting in unstructured WhatsApp/Telegram groups, or making physical visits to campus security guards—are fragmented, inefficient, and untraceable. **FindIt** replaces these outdated methods with a structured web application. 

The portal enables registered students to post detailed reports of lost or found items with images, descriptions, categories, and date-location metadata. Additionally, it features an **Admin Verification System** that safeguards user privacy, verifies claim authenticity before releasing contact details, and maintains a clean database of resolved reports.

---

## 3. Problem Statement

Campus environments lack a single, unified digital platform for reporting and recovering lost items. The current operational issues include:

1. **Information Fragmentation:** Notices are scattered across social media groups, physical bulletin boards, and security offices.
2. **Privacy Vulnerabilities:** Publicly posting phone numbers and student identity details on physical boards or social groups opens students to spam, harassment, and identity theft.
3. **High Rate of Fraudulent Claims:** Without verification, unauthorized individuals can claim high-value items (e.g., laptops, smartphones).
4. **Lack of Searchability & Tracking:** Paper notices cannot be indexed or filtered by category, date, or location. Users cannot easily search if their lost item has been handed over.
5. **No Historical Records or Analytics:** Campus administration has no data regarding lost-and-found trends, high-frequency loss zones, or resolution rates.

---

## 4. Objectives

The primary objectives of the **FindIt** system are:

* **Centralize Information:** Provide a single web application for all lost and found entries within the college campus.
* **Protect Privacy:** Hide sensitive personal contact details of the item reporter and claimant from the public view, routing communications safely through admin verification.
* **Streamline Reporting:** Enable fast, user-friendly item reporting with image uploads, categories, dates, and loss/found locations.
* **Enable Dynamic Searching & Filtering:** Allow users to instantly filter entries by category (ID Card, Electronics, Keys, Wallet, Bags, etc.), status (Lost, Found, Recovered), and keywords.
* **Enforce Admin Verification:** Ensure that item claims are authenticated by an authorized admin prior to returning the item to the rightful owner.
* **Maintain Real-time Dashboards:** Equip students and admins with actionable status tracking (Pending, Found, Recovered, Rejected).

---

## 5. Existing System

The existing system relies on manual and informal channels:

| Aspect | Existing System |
| :--- | :--- |
| **Medium** | Physical notice boards, WhatsApp/Telegram groups, security guards. |
| **Privacy** | Low; contact numbers and student names are publicly broadcasted. |
| **Search Capability** | None; manual scrolling or physical checks required. |
| **Verification** | Ineffective or non-existent; high risk of false claims. |
| **Record Keeping** | Paper registers managed by security, prone to loss/damage. |
| **Accessibility** | Restricted to campus hours and physical location proximity. |

---

## 6. Proposed System

The **FindIt** web portal replaces physical and informal mechanisms with a database-driven multi-role application:

* **Role-Based Access Control (RBAC):** Distinct interfaces for **Students** and **Admins**.
* **Categorized Item Listings:** Automated status tagging (`Lost`, `Found`, `Claimed`, `Recovered`).
* **Masked Contact & Claim System:** Instead of showing direct contact numbers, students submit a *"This Might Be Mine"* claim request along with proof/verification details.
* **Admin Verification Engine:** Admins review claim proofs and validate identities before issuing recovery receipts and approving claims.
* **Responsive Bootstrap Interface:** Fully functional across desktop browsers, laptops, tablets, and mobile devices.

---

## 7. Features

### A. Student Features
* **Account Registration & Login:** Secure authentication with encrypted passwords (`password_hash`).
* **Report Lost Item:** Submit lost item reports with title, category, description, last-seen location, date lost, and photo upload.
* **Report Found Item:** Upload details and images of items picked up on campus premises.
* **Advanced Search & Category Filter:** Live search bar to search items by name, location, or select specific categories.
* **Item Claim Submission:** Request ownership of a found item by providing specific identifying details not listed in the public description.
* **Personal Report Dashboard:** Monitor all submitted lost and found reports and check claim statuses in real time.
* **In-App Notifications:** Receive alerts when an admin updates report statuses or approves a claim.

### B. Admin Features
* **Admin Authentication:** Dedicated admin portal login.
* **Central Analytics Dashboard:** Total users, total lost reports, total found items, and successful recoveries counter.
* **Item Management:** View, approve, edit, or delete posted lost/found listings.
* **Claim Verification & Moderation:** Review claim requests, match owner proof against founder reports, and approve/reject claims.
* **User Management:** Manage student accounts, inspect user history, and deactivate unauthorized users.
* **System Reports & Logging:** Track unresolved items and system usage statistics.

---

## 8. Technology Stack

### **Frontend (Client-Side)**
* **HTML5:** Semantic layout structure (`<header>`, `<nav>`, `<section>`, `<div>`).
* **CSS3 & Bootstrap 5.3:** Customized Bootstrap utility classes, responsive grid layout, card components, badges, and modals.
* **JavaScript (ES6+):** Form validation, dynamic DOM manipulation, live search filtering, previewing images before submission.

### **Backend (Server-Side)**
* **PHP 8.x:** Core server-side application logic, dynamic page rendering, session management (`session_start()`), file handling, database interaction via `mysqli`.

### **Database Tier**
* **MySQL 8.x:** Relational Database Management System (RDBMS) for storing structured user, item, claim, and notification records.

### **Development & Web Server Environment**
* **XAMPP Server:** Cross-platform web server environment containing Apache HTTP Server, MariaDB/MySQL, and PHP interpreters.
* **DBMS Client:** phpMyAdmin for database initialization and schema configuration.

---

## 9. System Modules

```
                    +---------------------------------------+
                    |        FindIt Web Application        |
                    +---------------------------------------+
                                        |
                  +---------------------+---------------------+
                  |                                           |
        +-------------------+                       +-------------------+
        |  Student Module   |                       |   Admin Module    |
        +-------------------+                       +-------------------+
        | - Auth Management |                       | - Admin Login     |
        | - Report Lost     |                       | - User Mgmt       |
        | - Report Found    |                       | - Item Moderation |
        | - Search / Filter |                       | - Claim Approval  |
        | - Claim Item      |                       | - System Metrics  |
        | - My Reports      |                       | - Notifications   |
        +-------------------+                       +-------------------+
```

### Module 1: Authentication & User Profile Management
Handles student registration, authentication, session persistence, and password validation. Prevents unauthenticated access to system features.

### Module 2: Item Reporting Module (Lost & Found)
Enables uploading of lost or found item profiles. Processes image uploads to the server filesystem (`/uploads/`) and stores relative paths in the database.

### Module 3: Search, Filter & Catalog Module
Exposes a responsive gallery of lost and found items. Provides real-time filtering options based on item categories (ID Cards, Electronics, Wallets, etc.) and search keywords.

### Module 4: Claim & Verification Module
Allows potential owners to lodge verification requests. Privacy masking ensures student contact details are hidden until claim legitimacy is confirmed by administrators.

### Module 5: Administrative Control & Analytics Module
Provides system metrics, full CRUD access to database tables, user moderation, report clearance, and audit trailing.

---

## 10. CRUD Operations

| Entity | Create (C) | Read (R) | Update (U) | Delete (D) |
| :--- | :--- | :--- | :--- | :--- |
| **Users** | Student registers account (`register.php`) | Admin views list of users; system checks user credentials on login | User updates profile details | Admin deletes/deactivates user accounts |
| **Items** | Student posts Lost/Found item report (`report_lost.php`, `report_found.php`) | View listings, search items (`search.php`, `item_details.php`) | Update status (`Lost` $\rightarrow$ `Recovered`, `Found` $\rightarrow$ `Claimed`) | Admin or owner deletes report after item recovery |
| **Claims** | Student submits item claim proof | Admin reads and reviews submitted claim details | Admin updates claim status (`Pending` $\rightarrow$ `Approved` / `Rejected`) | Admin clears invalid or expired claim entries |
| **Notifications**| System generates notifications on status update | Student views alerts (`notifications.php`) | System marks notifications as `Read` | Admin/Student deletes old notifications |

---

## 11. Database Tables with Description

**Database Name:** `findit_db`

### Table 1: `users`
Stores student profile and credential records.

| Field Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique identifier for each user |
| `fullname` | `VARCHAR(100)` | `NOT NULL` | Full name of the student |
| `email` | `VARCHAR(100)` | `UNIQUE`, `NOT NULL` | College email address |
| `phone` | `VARCHAR(15)` | `NOT NULL` | Contact number |
| `password` | `VARCHAR(255)` | `NOT NULL` | Hash of user password (`bcrypt`) |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Date and time of registration |

---

### Table 2: `items`
Stores lost and found item listings posted by students.

| Field Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique item identifier |
| `user_id` | `INT(11)` | `FOREIGN KEY` (references `users.id`) | Reporter's User ID |
| `item_name` | `VARCHAR(150)` | `NOT NULL` | Title/name of the item |
| `category` | `VARCHAR(50)` | `NOT NULL` | Item category (ID Card, Phone, etc.) |
| `description` | `TEXT` | `NOT NULL` | Detailed description of the item |
| `location` | `VARCHAR(150)` | `NOT NULL` | Campus location where lost/found |
| `report_type` | `ENUM('Lost', 'Found')` | `NOT NULL` | Type of submission |
| `status` | `ENUM('Lost', 'Found', 'Pending', 'Recovered')` | `DEFAULT 'Lost'` | Current operational status |
| `image` | `VARCHAR(255)` | `NULLABLE` | Uploaded image file path |
| `report_date` | `DATE` | `NOT NULL` | Date when item was lost or found |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Record creation timestamp |

---

### Table 3: `claims`
Stores claim requests lodged by users claiming ownership of found items.

| Field Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique claim identifier |
| `item_id` | `INT(11)` | `FOREIGN KEY` (references `items.id`) | Associated item ID |
| `claimant_id` | `INT(11)` | `FOREIGN KEY` (references `users.id`) | ID of the student submitting claim |
| `proof_details` | `TEXT` | `NOT NULL` | Hidden identifying details provided as proof |
| `status` | `ENUM('Pending', 'Approved', 'Rejected')` | `DEFAULT 'Pending'` | Admin claim approval status |
| `claimed_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Timestamp when claim was lodged |

---

### Table 4: `admin_users`
Stores administrative account login credentials.

| Field Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique admin identifier |
| `username` | `VARCHAR(50)` | `UNIQUE`, `NOT NULL` | Admin username |
| `email` | `VARCHAR(100)` | `NOT NULL` | Admin email address |
| `password` | `VARCHAR(255)` | `NOT NULL` | Encrypted password |
| `role` | `VARCHAR(30)` | `DEFAULT 'SuperAdmin'` | Administrative privilege role |

---

## 12. System Architecture

The **FindIt** application is designed around a traditional **3-Tier Architecture**:

```
+-----------------------------------------------------------------------+
|                         CLIENT TIER (Presentation)                    |
|       Web Browser (HTML5 / CSS3 / Bootstrap 5 / JavaScript ES6+)      |
+-----------------------------------------------------------------------+
                                   |  HTTP / HTTPS Request
                                   v  HTTP Response
+-----------------------------------------------------------------------+
|                         APPLICATION TIER (Logic)                      |
|                  Apache Web Server + PHP 8.x Engine                   |
|  - Session Control   - Authentication   - CRUD Rules   - File Uploads |
+-----------------------------------------------------------------------+
                                   |  MySQLi Data Driver
                                   v  SQL Query Execution
+-----------------------------------------------------------------------+
|                          DATABASE TIER (Storage)                      |
|                           MySQL 8.x Database                          |
|    - Table: users    - Table: items    - Table: claims    - Admin     |
+-----------------------------------------------------------------------+
```

1. **Presentation Tier (Client):** Rendered in the browser using HTML5, Bootstrap 5, and JavaScript. Form inputs are validated on the client side before submission.
2. **Application Tier (Server):** Processed by Apache and PHP. Server-side scripts enforce authentication checks, execute business logic, filter input parameters, and format HTML output.
3. **Database Tier (Persistence):** MySQL relational database executing stored SQL operations to persist user accounts, item listings, and claim lifecycle statuses.

---

## 13. User Workflow

### A. Reporting & Claiming Workflow

```
[Student Logs In] ---> [Select 'Report Lost' or 'Report Found']
                            |
                            v
               [Fill Item Details & Upload Photo]
                            |
                            v
               [System Saves Record to MySQL]
                            |
                            v
           [Listing Appears in Search Notice Board]
                            |
                            v
        [Another Student Identifies Item as Theirs]
                            |
                            v
             [Clicks 'This Might Be Mine' Button]
                            |
                            v
               [Submits Ownership Verification Proof]
                            |
                            v
                 [Claim Sent to Admin Queue]
```

### B. Admin Verification Workflow

```
[Admin Logs into Portal] ---> [Open Claims Queue]
                                    |
                                    v
                     [Review Owner Proof vs Item Description]
                                    |
                    +---------------+---------------+
                    |                               |
                    v                               v
            [Proof Validated]              [Proof Insufficient]
                    |                               |
                    v                               v
             [Approve Claim]                 [Reject Claim]
                    |                               |
                    v                               v
         [Item Status = 'Recovered']     [Item Remains Listed]
         [Notify Both Parties]           [Notify Claimant]
```

---

## 14. Security Features

* **Password Encryption:** Sensitive user passwords are never stored in plain text. PHP’s native `password_hash()` (implementing `BCRYPT`) is employed during registration, and verified via `password_verify()` during login.
* **Session Protection:** All protected student (`dashboard.php`, `report_lost.php`) and admin (`admin/dashboard.php`) routes start with `session_start()` and check session tokens. Unauthenticated requests are automatically redirected to `login.php`.
* **Privacy Data Masking:** Reporter phone numbers and email addresses are hidden on public item listings to protect students from unsolicited messages or misuse of contact details.
* **SQL Injection Prevention:** Input parameters received through `POST` and `GET` undergo string sanitization (`mysqli_real_escape_string()`) and prepared statements to defend against malicious SQL injections.
* **File Upload Sanitization:** Images uploaded via forms are checked for file existence, stored using unique file naming formats, and restricted to upload directories to block web shell execution.

---

## 15. Dashboard Overview

### Student Dashboard (`dashboard.php`)
* **Quick Stats:** Counters showing total active lost items, total found items, and items successfully returned.
* **Navigation Header:** Links to *Report Lost*, *Report Found*, *Search Notice Board*, *My Reports*, and *Notifications*.
* **My Submissions Table:** Lists all items reported by the logged-in student along with status badges (`Lost` [Red], `Found` [Green], `Recovered` [Blue], `Pending` [Yellow]).

### Admin Dashboard (`admin/dashboard.php`)
* **Analytics Cards:** System-wide counters for Total Users, Active Listings, Pending Claims, and Resolved Items.
* **Pending Claims Moderation Table:** Displays incoming claim proofs submitted by students, providing action buttons to **Approve** or **Reject**.
* **Listing Management Interface:** Enables admins to remove fake reports, clear obsolete entries, or update status parameters directly.

---

## 16. Advantages

1. **Centralized Platform:** Replaces fragmented channels with a single, dedicated campus domain.
2. **Enhanced Privacy:** Students can report items without publicly broadcasting their phone numbers.
3. **Fraud Minimization:** Admin claim verification ensures high-value items are delivered only to proven owners.
4. **Time & Effort Savings:** Fast keyword search and category filtering eliminate manual searching across campus.
5. **Responsive & Lightweight:** Runs efficiently on low-bandwidth networks and mobile web browsers without installing heavy native apps.

---

## 17. Limitations

1. **Manual Verification Requirement:** Admins must manually review verification claims, which may introduce brief delays during non-working hours.
2. **Dependence on Internet Connectivity:** Requires active internet access to view or upload notice board entries.
3. **No Automatic Image Recognition:** Matching lost and found items currently relies on human text searching rather than computer-assisted visual matching.

---

## 18. Future Scope

The **FindIt** portal is designed with a modular architecture that supports future extensions:

1. **AI-Powered Image Matching:** Integrating Computer Vision models (e.g., OpenCV, TensorFlow.js) to compare photos of lost items against newly uploaded found items and calculate similarity scores automatically.
2. **QR Code Verification:** Generating unique QR codes for approved claims. The owner presents the QR code to campus security/admin to scan and confirm physical item hand-off.
3. **Automated Notification System (Email & SMS/WhatsApp):** Integrating PHPMailer or Twilio API to send instant automated email/SMS alerts whenever a potential match or claim update occurs.
4. **Cross-Platform Mobile Application:** Developing native iOS and Android mobile apps using Flutter or React Native with push notification support.

---

## 19. Conclusion

The **FindIt – Campus Lost & Found Notice Board** provides a reliable, secure, and modern digital solution to a common problem faced in educational institutions. By transitioning from informal social media posts and paper notices to a structured, database-backed web portal, **FindIt** streamlines the reporting, searching, and claim verification lifecycle. 

With built-in privacy protection, admin oversight, and real-time report tracking, the system protects student data while maximizing the likelihood of returning misplaced items to their rightful owners. The project demonstrates a practical application of the Web Application Development stack (HTML, CSS, Bootstrap, JS, PHP, MySQL) and serves as an extensible foundation for future enhancements like AI visual matching and mobile applications.

---

### **Prepared for Academic Evaluation**
* **Project Title:** FindIt – Campus Lost & Found Notice Board
* **Degree:** Bachelor of Computer Applications (BCA)
* **Environment:** XAMPP (Apache, PHP, MySQL)
