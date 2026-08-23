# Project Report

## Jahanzaib Mobile – Local Mobile Business Management & Showcase Website

**Academic Final Project Report**

---

## 1. Introduction

Jahanzaib Mobile is a local mobile phone retail, accessories, and repair services business located in Quetta, Balochistan, Pakistan. This project presents a complete web-based solution for the business, combining a professional public-facing website with a secure admin management panel.

The system allows the business to showcase its products and services online, accept customer inquiries through a contact form, and manage all content through a password-protected admin dashboard. The project demonstrates the practical application of web development technologies including HTML5, CSS3, Bootstrap, PHP, MySQL, and JavaScript/jQuery.

---

## 2. Business Problem

Local mobile phone shops in Quetta face several challenges in the modern digital landscape:

**Limited Online Presence:** Most local mobile businesses rely solely on foot traffic and word-of-mouth. Without a website, potential customers cannot discover the business online, browse products, or learn about services before visiting the store.

**Difficulty Showcasing Products:** Physical stores can only display a limited number of products. Customers have no way to view the full catalog, compare prices, or check availability remotely.

**Manual Customer Inquiries:** Customer questions and service requests are typically handled through phone calls or in-person visits. There is no structured system for capturing and managing these inquiries, leading to lost opportunities.

**Poor Digital Presentation:** Without a professional online presence, the business appears less trustworthy compared to competitors who have invested in digital platforms.

**Lack of Centralized Content Management:** Product information, pricing, and service details are scattered across different platforms or maintained manually, making updates time-consuming and inconsistent.

---

## 3. Proposed Solution

The Jahanzaib Mobile website addresses these challenges through a comprehensive web application:

**Professional Public Website:** A responsive, modern 5-page website (Home, About, Products/Services, Gallery, Contact) that establishes a credible online presence and showcases the business professionally.

**Dynamic Product Catalog:** Products are loaded from a MySQL database, allowing the admin to add, update, and remove products without technical knowledge. Customers can browse by category, search, and view detailed product information.

**Contact Form Integration:** A functional contact form captures customer inquiries directly into the database, ensuring no potential customer is lost and enabling organized follow-up.

**Admin Management Panel:** A secure dashboard allows the business owner to manage all website content — products, services, gallery images, and messages — from a single interface.

**Image Upload System:** Products and gallery items support image uploads with proper validation, ensuring high-quality visual presentation of the business offerings.

**Responsive Design:** The website functions perfectly across desktop computers, laptops, tablets, and smartphones, reaching customers on any device.

---

## 4. Technologies Used

### Frontend
- **HTML5** — Semantic page structure and content markup
- **CSS3** — Custom styling, animations, and responsive design
- **Bootstrap 5** — Responsive grid system, components, and layout utilities
- **JavaScript** — Client-side interactivity, form validation, and dynamic filtering
- **jQuery** — Simplified DOM manipulation, event handling, and AJAX-ready functionality

### Backend
- **PHP 7.4+** — Server-side logic, CRUD operations, session management, and file handling
- **MySQLi** — Database queries with prepared statements for security

### Database
- **MySQL** — Relational database management with 6 related tables

### Development Environment
- **XAMPP** — Local Apache server with MySQL and PHP

### AI Tools
- **Code assistance** — Used for code generation, debugging help, and architecture planning
- **UI/UX suggestions** — Used for color scheme selection, layout patterns, and design improvements
- **Content generation** — Used for business descriptions, sample data creation, and documentation drafting

---

## 5. Main Features

### Public Website Features
1. **Responsive Navigation** — Sticky navbar with mobile hamburger menu
2. **Hero Section** — Compelling headline, business description, and call-to-action buttons
3. **Featured Products** — Dynamically loaded from database with images and prices
4. **Services Overview** — Professional service cards with icons and pricing
5. **Why Choose Us** — Feature highlights with icons and descriptions
6. **Gallery** — Category-filtered image gallery with lightbox modal
7. **Contact Form** — Validated form that saves messages to database
8. **Business Information** — Address, phone, email, and business hours

### Admin Panel Features
1. **Secure Authentication** — Login with password hashing and session management
2. **Dashboard** — Overview statistics, recent messages, recent products, quick actions
3. **Product Management** — Full CRUD with image upload, category assignment, stock status
4. **Service Management** — Full CRUD with icon selection and pricing
5. **Gallery Management** — Full CRUD with image upload and category tagging
6. **Message Management** — View, mark as read, delete contact form submissions

---

## 6. Database Design

### Tables and Relationships

**admins** (id, username, email, password, full_name, created_at)
- Stores administrator accounts with hashed passwords

**categories** (id, name, description, created_at)
- Product categories for organizing the catalog

**products** (id, category_id, name, description, price, image, stock_status, is_featured, created_at, updated_at)
- Individual products linked to categories via foreign key

**services** (id, name, description, price, icon, image, is_active, created_at, updated_at)
- Mobile repair and maintenance services

**gallery** (id, title, description, category, image, created_at)
- Gallery images organized by category

**contact_messages** (id, name, email, phone, subject, message, is_read, created_at)
- Customer contact form submissions

### Key Relationships
- `products.category_id` → `categories.id` (Foreign Key with CASCADE DELETE)
- Categories can have multiple products (one-to-many relationship)

### Design Principles
- Primary keys on all tables
- Proper data types and constraints (NOT NULL, ENUM, etc.)
- Timestamps for tracking record creation and updates
- Foreign key relationships for data integrity

---

## 7. AI Tools Used

The following AI tools were used responsibly throughout the project:

1. **Code Planning & Architecture** — AI assisted in designing the database schema, file structure, and PHP backend architecture.

2. **Code Generation** — AI helped generate PHP CRUD operations, SQL queries, HTML templates, and CSS styling patterns.

3. **Debugging Assistance** — AI helped identify and resolve issues with database connections, file upload handling, session management, and responsive design.

4. **UI/UX Suggestions** — AI recommended color schemes, card layouts, navigation patterns, and mobile-friendly design approaches.

5. **Content Generation** — AI helped draft business descriptions, product details, and sample data content appropriate for a Quetta-based mobile business.

6. **Testing & QA** — AI generated testing checklists and helped identify potential security vulnerabilities.

All AI-generated code was reviewed, tested, and modified to fit the specific requirements of this project.

---

## 8. Challenges Faced

1. **Database Relationships** — Designing the schema with proper foreign keys and ensuring CASCADE DELETE worked correctly required careful planning and testing.

2. **Image Upload Security** — Implementing secure file uploads with MIME type validation, extension checking, and safe file naming was complex but essential for preventing security vulnerabilities.

3. **CRUD Implementation** — Building complete CRUD operations for multiple entity types (products, services, gallery) while maintaining code consistency and preventing bugs required systematic approach.

4. **Responsive Design** — Ensuring the website looked professional across all screen sizes (320px to 1440px+) required extensive testing and adjustment of CSS layouts.

5. **Framework Integration** — Combining Bootstrap 5 for layout and components with custom CSS for unique styling without conflicts required careful CSS specificity management.

6. **Authentication Security** — Implementing proper password hashing, session management, and access control for the admin panel while keeping it simple enough for a student project.

7. **File Management** — Handling image uploads, replacements, and deletions across multiple CRUD operations while preventing orphaned files and database mismatches.

---

## 9. Conclusion

The Jahanzaib Mobile website project successfully demonstrates the application of full-stack web development technologies to solve a real-world business problem. The solution provides:

- A professional online presence for a local business in Quetta
- Dynamic content management through an admin panel
- Secure user authentication and data handling
- Responsive design accessible across all devices
- Complete CRUD operations for products, services, and gallery

The project showcases practical skills in HTML5, CSS3, Bootstrap, PHP, MySQL, JavaScript, and security best practices. It demonstrates how web technologies can be combined to create a functional, secure, and visually appealing business management system.

The use of AI tools throughout the project was handled responsibly, with AI serving as an assistant for code generation, debugging, and planning, while all final decisions and implementations were reviewed and validated by the developer.

---

*Report prepared for Academic Final Project Submission*

*Jahanzaib Mobile — Quetta, Balochistan, Pakistan*
