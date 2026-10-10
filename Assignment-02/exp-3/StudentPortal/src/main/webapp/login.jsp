<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Portal | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="brand-icon">🎓</div>
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Student Portal</h1>
        <p class="muted">Sign in to explore student profiles and documents.</p>

        <% if (request.getParameter("error") != null) { %>
            <div class="alert">Invalid username or password. Please try again.</div>
        <% } %>

        <form action="login" method="post">
            <label for="username">Username</label>
            <input id="username" name="username" type="text"
                   placeholder="Enter username" autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   placeholder="Enter password" autocomplete="current-password" required>

            <button type="submit" class="primary-button">Login to Portal <span>→</span></button>
        </form>
        <div class="demo-note">Demo account: <b>admin</b> / <b>admin123</b></div>
    </main>
</body>
</html>
