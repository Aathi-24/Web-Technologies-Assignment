<?php
require "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid student ID.");
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit("Student not found.");
}

$name = $student["name"];
$roll = $student["roll_number"];
$email = $student["email"];
$phone = $student["phone"] ?? "";
$course = $student["course"];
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
        $error = "Enter a valid roll number.";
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
                "UPDATE students
                 SET name = ?,
                     roll_number = ?,
                     email = ?,
                     phone = ?,
                     course = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $name,
                $roll,
                $email,
                $phone,
                $course,
                $id
            ]);

            setFlash("Student record updated successfully!");
            redirect("view_student.php?id=" . $id);

        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $error = "This roll number is already assigned to another student.";
            } else {
                error_log($e->getMessage());
                $error = "Unable to update the student record.";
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div>
        <h2>🎓 EduAdmin</h2>
        <p>Edit student information</p>
    </div>

    <nav class="nav-links">
        <a href="index.php">🏠 Dashboard</a>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <h1>✏️ Edit Student</h1>
        <p>Update the student's information below.</p>
    </div>

    <section class="card">

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input
                        id="name"
                        name="name"
                        maxlength="100"
                        required
                        value="<?= e($name) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="roll_number">Roll Number *</label>
                    <input
                        id="roll_number"
                        name="roll_number"
                        maxlength="30"
                        pattern="[A-Za-z0-9/-]{3,30}"
                        required
                        value="<?= e($roll) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        required
                        value="<?= e($email) ?>"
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
                    >
                </div>

                <div class="form-group">
                    <label for="course">Course *</label>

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
                    Save Changes
                </button>

                <a
                    href="view_student.php?id=<?= $id ?>"
                    class="btn btn-secondary"
                >Cancel</a>
            </div>

        </form>

    </section>

</main>

<footer>© 2026 EduAdmin</footer>

<script src="validation.js"></script>

</body>
</html>