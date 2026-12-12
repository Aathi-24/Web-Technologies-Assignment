# 🌐 Web Technologies Course Assignments

A comprehensive collection of frontend and full-stack web applications developed as part of my **Web Technologies** course. This repository is organized into two main assignments covering foundational HTML/CSS/JavaScript exercises as well as backend database-driven portals using PHP, Java Servlets/JSP, and MySQL.

---

## 📂 Repository Structure

```text
Web-Technologies-Assignment/
│
├── Assignment-01/                     # Frontend & JavaScript Lab Projects
│   ├── WWW-Concepts/
│   │   └── index.html
│   ├── Student-Admission-Form/
│   │   ├── index.html
│   │   └── style.css
│   ├── Fashion-Store/
│   │   ├── index.html
│   │   └── style.css
│   ├── Student-Grade-Calculator/
│   │   ├── index.html
│   │   ├── style.css
│   │   └── script.js
│   └── Supermarket-Billing-System/
│       ├── index.html
│       ├── style.css
│       └── script.js
│
└── Assignment-02/                     # Full-Stack & Database Mini Projects
    ├── Student-Admission-Portal/
    ├── Student-Record-Management/
    └── Student-Profile-Portal/
```

---

## 📌 Assignment 01: Web Technology Lab Projects

A collection of simple and responsive web applications built using **HTML5, CSS3, and JavaScript** to master layout design, styling, form handling, and client-side DOM manipulation.

### 1. World Wide Web – Basic Concepts (`WWW-Concepts/`)
An educational webpage explaining the fundamental architecture and working principles of the World Wide Web.
* **Topics Covered:** Internet overview, computer network concepts, URL structure, domain names, web browsers vs. web servers, website working principles, and client-side vs. server-side scripting.
* **Technologies:** HTML5, CSS3

### 2. Student Admission Form (`Student-Admission-Form/`)
A responsive college admission form designed to collect student personal, academic, and address details.
* **Features & Concepts:** Multiple HTML5 input types, built-in form validation, CSS3 selectors, CSS Box Model, and responsive web design.
* **Technologies:** HTML5, CSS3

### 3. Fashion Store Homepage (`Fashion-Store/`)
An interactive landing page for an online fashion store focused on visual appeal and user engagement.
* **Features & Concepts:** Navigation bar, hero banner, shopping categories, trending product cards, special discount section, multi-column layouts, hover transitions, and CSS3 animations.
* **Technologies:** HTML5, CSS3

### 4. Student Grade Calculator (`Student-Grade-Calculator/`)
A JavaScript-powered application that evaluates marks across five subjects and dynamically generates a result summary.
* **Features:** Input validation, total and average percentage calculation, pass/fail status check (minimum 40 marks required per subject), and automatic grade assignment:

  | Average Marks | Grade |
  | :--- | :--- |
  | 90 – 100 | **A+** |
  | 80 – 89 | **A** |
  | 70 – 79 | **B** |
  | 60 – 69 | **C** |
  | 50 – 59 | **D** |
  | Below 50 | **F** |
* **Technologies:** HTML5, CSS3, JavaScript

### 5. Supermarket Billing System (`Supermarket-Billing-System/`)
A dynamic billing utility that computes item totals and applies conditional discounts.
* **Features:** Accepts names, quantities, and unit prices for three products; calculates individual and total amounts; automatically applies a **10% discount** when the total exceeds **₹2,000**; displays final payable amount with a form reset option.
* **Technologies:** HTML5, CSS3, JavaScript

---

## 📌 Assignment 02: Web Technology Mini Projects

A collection of three end-to-end web applications demonstrating interactive validation, server-side programming, relational database connectivity, session tracking, and file handling.

### 1. Student Admission Registration Portal (`Student-Admission-Portal/`)
A responsive registration website enabling students to submit personal details and course preferences.
* **Features:** Interactive registration form, course selection, password validation, and custom JavaScript form validation.
* **Technologies:** HTML5, CSS3, JavaScript

### 2. Student Record Management System (`Student-Record-Management/`)
A PHP and MySQL application for managing student data and academic files with full CRUD support.
* **Features:** Add, view, update, delete, and search student records; upload and download profile images and documents.
* **Technologies:** PHP, MySQL, HTML5, CSS3, JavaScript

### 3. Student Profile Portal (`Student-Profile-Portal/`)
A Java enterprise web application that authenticates users and displays student profiles stored in a MySQL database.
* **Features:** User login authentication, HTTP session management, JDBC database connectivity, dynamic JSP rendering, and profile image/document viewing and downloads.
* **Technologies:** Java, Servlets, JSP, JDBC, MySQL, HTML5, CSS3

---

## 🛠️ Technologies & Tools Required

| Category | Technologies / Tools |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (DOM Manipulation & Validation) |
| **Backend** | PHP, Java (Servlets, JSP, JDBC) |
| **Database** | MySQL, MySQL Connector/J |
| **Servers & IDEs** | Visual Studio Code (with Live Server), XAMPP, Apache Tomcat, Java JDK |

---

## 🚀 How to Run the Projects

### 1. Clone the Repository
```bash
git clone https://github.com
cd Web-Technologies-Assignment
```

### 2. Running Static Frontend Projects (`Assignment-01` & `Student-Admission-Portal`)
1. Open the desired project subfolder in **Visual Studio Code**.
2. Open `index.html` directly in any modern browser, or right-click and select **Open with Live Server**.

### 3. Running the PHP & MySQL Project (`Student-Record-Management`)
1. Copy the `Student-Record-Management` folder into your XAMPP `htdocs` directory.
2. Start **Apache** and **MySQL** via the XAMPP Control Panel.
3. Import the database schema (`.sql` file) into **phpMyAdmin** and verify database credentials in your PHP config file.
4. Visit `http://localhost/Student-Record-Management/` in your browser.

### 4. Running the Java Servlet/JSP Project (`Student-Profile-Portal`)
1. Ensure **Java JDK**, **Apache Tomcat**, and **MySQL** are installed and running.
2. Place `MySQL Connector/J` in your project's `WEB-INF/lib` directory and import the database tables into MySQL.
3. Deploy the project onto **Apache Tomcat** and access it via `http://localhost:8080/Student-Profile-Portal/`.

---

## 🎯 Key Learning Outcomes

* **Frontend Engineering:** Designing responsive, accessible user interfaces using semantic HTML5, CSS3 Flexbox/Grid, animations, and the Box Model.
* **Client-Side Scripting:** Applying JavaScript variables, conditionals, loops, functions, form validation, and real-time DOM manipulation.
* **Backend & Database Integration:** Implementing full CRUD operations, file uploads/downloads, and relational data storage using PHP/MySQL and Java Servlets/JSP/JDBC.
* **Authentication & State:** Building secure login workflows and managing user sessions across dynamic web pages.

---

⭐ *If you find these projects helpful, feel free to star and explore the repository!*
