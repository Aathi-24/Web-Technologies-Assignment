<?php
require "db.php";

$name = "";
$roll = "";
$email = "";
$phone = "";
$course = "";
$error = "";

$courses = [
    "Computer Science and Engineering",
    "Information Technology",
    "Electronics and Communication Engineering",
    "Electrical and Electronics Engineering",
    "Mechanical Engineering",
    "Civil Engineering"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrf();

    $name = trim($_POST["name"] ?? "");
    $roll = trim($_POST["roll_number"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");

    if (
        strlen($name) < 2 ||
        strlen($name) > 100 ||
        !preg_match("/^[\p{L}\p{M} .'-]+$/u", $name)
    ) {
        $error = "Enter a valid student name.";
    } elseif (
        !preg_match("/^[A-Za-z0-9\/-]{3,30}$/", $roll)
    ) {
        $error = "Enter a valid roll number (3–30 characters).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (
        $phone !== "" &&
        !preg_match("/^[0-9+() -]{7,15}$/", $phone)
    ) {
        $error = "Enter a valid phone number.";
    } elseif (!in_array($course, $courses, true)) {
        $error = "Please select a valid course.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students
                (name, roll_number, email, phone, course)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $roll,
                $email,
                $phone,
                $course
            ]);

            $id = (int) $pdo->lastInsertId();

            setFlash("Student added successfully!");
            redirect("view_student.php?id=" . $id);

        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $error = "This roll number is already registered.";
            } else {
                error_log($e->getMessage());
                $error = "Unable to add the student. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div>
        <h2>🎓 EduAdmin</h2>
        <p>Add a new student record</p>
    </div>

    <nav class="nav-links">
        <a href="index.php">🏠 Dashboard</a>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <h1>➕ Register New Student</h1>
        <p>Enter the student's information to create a record.</p>
    </div>

    <section class="card">

        <div class="card-heading">
            <h2>Student Information</h2>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" id="studentForm">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Full Name <span>*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        required
                        value="<?= e($name) ?>"
                        placeholder="Enter student name"
                    >
                </div>

                <div class="form-group">
                    <label for="roll_number">Roll Number <span>*</span></label>
                    <input
                        type="text"
                        id="roll_number"
                        name="roll_number"
                        maxlength="30"
                        pattern="[A-Za-z0-9/-]{3,30}"
                        required
                        value="<?= e($roll) ?>"
                        placeholder="e.g. CSE101"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span>*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        required
                        value="<?= e($email) ?>"
                        placeholder="student@example.com"
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        maxlength="15"
                        value="<?= e($phone) ?>"
                        placeholder="Enter phone number"
                    >
                </div>

                <div class="form-group">
                    <label for="course">Course <span>*</span></label>

                    <select id="course" name="course" required>
                        <option value="">Select a course</option>

                        <?php foreach ($courses as $item): ?>
                            <option
                                value="<?= e($item) ?>"
                                <?= $course === $item ? "selected" : "" ?>
                            >
                                <?= e($item) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Create Student Record
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </section>

</main>

<footer>© 2026 EduAdmin</footer>

<script src="validation.js"></script>

</body>
</html>