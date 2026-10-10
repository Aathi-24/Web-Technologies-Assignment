STUDENT PROFILE PORTAL - Java Servlet, JSP, JDBC, MySQL
======================================================

REQUIREMENTS
- JDK 11 or newer
- Apache Tomcat 10.1+ (Jakarta Servlet)
- MySQL 8+
- MySQL Connector/J JAR
- IDE such as Eclipse

PROJECT STRUCTURE
src/main/java/com/student/DBConnection.java
src/main/java/com/student/LoginServlet.java
src/main/java/com/student/StudentServlet.java
src/main/java/com/student/FileServlet.java
src/main/webapp/login.jsp
src/main/webapp/students.jsp
src/main/webapp/style.css
src/main/webapp/WEB-INF/web.xml
database.sql
sample-uploads/photo.png
sample-uploads/certificate.pdf

SETUP
1. Create a Dynamic Web Project named StudentPortal, configured for Tomcat 10.1.
2. Copy the files from src/main/java and src/main/webapp into the matching project folders.
3. Add MySQL Connector/J to the project's Build Path / WEB-INF/lib.
4. Run database.sql in MySQL Workbench or phpMyAdmin.
5. Open DBConnection.java and set your MySQL username/password.
6. Create a folder named student-uploads in your home directory:
   Windows: C:\Users\<your-user>\student-uploads
   Linux/macOS: ~/student-uploads
7. Copy sample-uploads/photo.png and sample-uploads/certificate.pdf into that folder.
8. In FileServlet.java, UPLOAD_DIR uses the user's home directory + student-uploads.
9. Run on Tomcat and open:
   http://localhost:8080/StudentPortal/
10. Login:
    Username: admin
    Password: admin123

NOTES
- This is a simple academic demo. The SQL demo user uses a plain-text password for
  simplicity only. Production applications must use password hashing, logout,
  CSRF protection, and proper authorization.
- Keep uploaded files outside the public web directory. This app only streams
  image files and PDF documents to logged-in users.
- If your IDE uses Maven, add mysql-connector-j and Jakarta Servlet API dependencies
  to pom.xml instead of manually adding JAR files.
