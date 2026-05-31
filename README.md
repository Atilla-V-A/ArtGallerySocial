# PINArt - Digital Art Gallery Platform 🎨

PINArt is a modern, secure, and asynchronous (AJAX-based) digital art gallery platform that connects digital artists with art enthusiasts. Developed with a **Mobile-First** approach, the project eliminates traditional page-reloading bottlenecks by utilizing a lightweight backend API coupled with dynamic frontend components to deliver a fluid, native-app-like user experience (UX).

---

## 🚀 Key Features & Architectural Design

### 1. Asynchronous (AJAX) & RESTful API Engine
The platform minimizes full-page reloads to optimize performance and responsiveness. Utilizing the JavaScript **Fetch API**, the frontend seamlessly communicates with backend PHP endpoints:
* **Comment Full-CRUD Operations:** Handled dynamically via `comments_api.php`. Users can List (Read), Add (Create), Edit (Update), and Delete comments asynchronously without losing their scroll position on the page.
* **Like System:** Powered by `likes_api.php`, toggling a like directly registers in the database and updates the heart icon state and counter instantly on the UI.
* **Asynchronous Cookie Approval:** User consent is processed and saved in the background via `cookie_api.php`.

### 📱 2. Advanced Responsive Design (UI/UX)
The interface dynamically adapts to any screen resolution using Bootstrap 5's fluid **Grid** and **Flexbox** engines:
* **`includes/header.php`:** Configures the crucial mobile scaling viewport rules and transforms the navigation links into a sleek mobile "hamburger menu" (`navbar-expand-lg`) on smaller viewports.
* **`index.php` (Explore Feed):** Built with responsive breakpoints (`col-12 col-md-6 col-lg-4`), forcing artwork cards to display in a premium 3-column layout on desktops, a 2-column layout on tablets, and a clean single-column vertical feed on smartphones.
* **Fluid Imagery:** Utilizing `object-fit: cover` and `object-fit: contain` custom styles ensures that artworks uploaded with varying aspect ratios maintain architectural symmetry across all devices without stretching or distorting.

### 🔒 3. Security Layers & Data Sanitization
* **SQL Injection Prevention:** Every incoming user input is sanitized using `mysqli_real_escape_string()`, and critical identifier parameters are strictly cast into integers `(int)`.
* **XSS (Cross-Site Scripting) Mitigation:** Dynamic string rendering is processed through `htmlspecialchars()` to prevent malicious script injections from executing in the browser environment.
* **Business Logic Authorization Security:** To prevent horizontal privilege escalation, a user cannot delete or edit someone else'




##  🛠️ Installation & Environment Setup
Local Development (Localhost / XAMPP)
Clone or download this repository and place the pinart directory into your local server root (e.g., xampp/htdocs/).

Navigate to localhost/phpmyadmin in your web browser.

Create a new database named pinart. Go to the Import tab, select the provided .sql database script from the project folder, and execute it.

Open db.php and update your local database credentials (host, username, password, database name).

Open your browser and go to localhost/pinart to run the application.

Production Deployment (cPanel / InfinityFree)
Provision a remote MySQL database via your hosting control panel and import the local SQL structural schema.

Update db.php variables with the production database credentials (Host, User, Pass, DBName) assigned by your provider.

Upload all files from the local directory into the root public folder (typically htdocs or public_html) via FTP or the built-in File Manager.

Select the uploads/ folder on the remote server and update its folder write permissions (CHMOD) to 755 (or 777 depending on host environment restrictions) to allow image uploads.

💻 Tech Stack
Backend: PHP 8.x, MySQLi (Relational Database Management)

Frontend: HTML5, Modern CSS3 (Flexbox & Grid Layouts)

UI Framework: Bootstrap v5.3.3

Asynchronous Engine: Vanilla JavaScript (Fetch API & Asynchronous DOM Manipulation)
