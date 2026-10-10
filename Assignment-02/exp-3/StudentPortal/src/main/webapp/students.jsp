<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.util.List,java.util.Map" %>
<%!
    private String safe(String value) {
        if (value == null) return "";
        return value.replace("&", "&amp;")
                    .replace("<", "&lt;")
                    .replace(">", "&gt;")
                    .replace("\"", "&quot;")
                    .replace("'", "&#x27;");
    }
%>
<%
    if (session.getAttribute("username") == null) {
        response.sendRedirect("login.jsp");
        return;
    }
    List<Map<String, String>> students =
        (List<Map<String, String>>) request.getAttribute("students");
%>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Profiles</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand"><span class="brand-small">🎓</span> Student Portal</div>
        <div class="welcome">Signed in as <b><%= safe((String) session.getAttribute("username")) %></b></div>
    </header>

    <main class="page-wrap">
        <section class="hero">
            <div>
                <p class="eyebrow">STUDENT DIRECTORY</p>
                <h1>Meet our students</h1>
                <p class="muted">Profiles, departments and shared documents in one place.</p>
            </div>
            <div class="count-badge">👥 <%= students == null ? 0 : students.size() %> students</div>
        </section>

        <section class="student-grid">
        <% if (students != null && !students.isEmpty()) {
               for (Map<String, String> s : students) { %>
            <article class="student-card">
                <div class="card-top">
                    <% if (s.get("image") != null && !s.get("image").isBlank()) { %>
                        <img class="avatar"
                             src="file?id=<%= safe(s.get("id")) %>&amp;type=image"
                             alt="Profile photo of <%= safe(s.get("name")) %>">
                    <% } else { %>
                        <div class="avatar avatar-placeholder">👤</div>
                    <% } %>
                    <span class="student-tag">STUDENT</span>
                </div>
                <h2><%= safe(s.get("name")) %></h2>
                <p class="department"><%= safe(s.get("department")) %></p>
                <div class="detail-line"><span>✉️</span><%= safe(s.get("email")) %></div>
                <div class="card-footer">
                    <% if (s.get("document") != null && !s.get("document").isBlank()) { %>
                        <a class="document-button"
                           href="file?id=<%= safe(s.get("id")) %>&amp;type=document">📄 Download document</a>
                    <% } else { %>
                        <span class="no-document">No document uploaded</span>
                    <% } %>
                </div>
            </article>
        <%     }
           } else { %>
            <div class="empty-state">
                <div>📚</div>
                <h2>No student records yet</h2>
                <p>Add student records to the <code>students</code> table in MySQL.</p>
            </div>
        <% } %>
        </section>
        <footer>Student Portal · Servlet + JSP + JDBC + MySQL</footer>
    </main>
</body>
</html>
