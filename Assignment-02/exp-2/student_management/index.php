<?php
require "db.php";

$search = trim($_GET["search"] ?? "");

$sql = "
    SELECT s.*,
        (
            SELECT f.file_path
            FROM student_files f
            WHERE f.student_id = s.id
              AND f.file_type LIKE 'image/%'
            ORDER BY f.uploaded_at DESC, f.id DESC
            LIMIT 1
        ) AS profile_image,
        (
            SELECT COUNT(*)
            FROM student_files f
            WHERE f.student_id = s.id
        ) AS file_count
    FROM students s
";

$params = [];

if ($search !== "") {
    $sql .= " WHERE s.name LIKE :name
              OR s.roll_number LIKE :roll
              OR s.course LIKE :course";

    $term = "%" . $search . "%";

    $params = [
        "name" => $term,
        "roll" => $term,
        "course" => $term
    ];
}

$sql .= " ORDER BY s.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$totalStudents = (int) $pdo->query(
    "SELECT COUNT(*) FROM students"
)->fetchColumn();

$totalFiles = (int) $pdo->query(
    "SELECT COUNT(*) FROM student_files"
)->fetchColumn();

$totalCourses = (int) $pdo->query(
    "SELECT COUNT(DISTINCT course) FROM students"
)->fetchColumn();

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div>
        <h2>🎓 EduAdmin</h2>
        <p>Student Record Management System</p>
    </div>

    <nav class="nav-links">
        <a href="index.php">🏠 Dashboard</a>
        <a href="add_student.php">➕ Add Student</a>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <h1>Welcome, Administrator! 👋</h1>
        <p>Manage student records, profile images and important documents.</p>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash["type"]) ?>">
            <?= e($flash["message"]) ?>
        </div>
    <?php endif; ?>

    <section class="stats">

        <div class="stat-card">
            <div class="icon">👨‍🎓</div>
            <p>Total Students</p>
            <h2><?= $totalStudents ?></h2>
        </div>

        <div class="stat-card">
            <div class="icon">📚</div>
            <p>Courses Represented</p>
            <h2><?= $totalCourses ?></h2>
        </div>

        <div class="stat-card">
            <div class="icon">📁</div>
            <p>Uploaded Files</p>
            <h2><?= $totalFiles ?></h2>
        </div>

    </section>

    <section class="card">

        <div class="card-heading">
            <h2>👥 Student Directory</h2>

            <a href="add_student.php" class="btn btn-primary">
                + Add Student
            </a>
        </div>

        <form method="GET" class="search-form" style="margin-bottom: 20px;">
            <input
                type="search"
                name="search"
                placeholder="Search name, roll number or course..."
                value="<?= e($search) ?>"
            >

            <button type="submit" class="btn btn-primary">
                🔍 Search
            </button>

            <?php if ($search !== ""): ?>
                <a href="index.php" class="btn btn-secondary">
                    Clear
                </a>
            <?php endif; ?>
        </form>

        <?php if (count($students) > 0): ?>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Roll Number</th>
                            <th>Course</th>
                            <th>Documents</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <?php if ($student["profile_image"]): ?>
                                    <img
                                        src="<?= e($student["profile_image"]) ?>"
                                        alt="Student profile"
                                        class="student-avatar"
                                    >
                                <?php else: ?>
                                    <span class="student-avatar">
                                        <?= e(strtoupper(substr($student["name"], 0, 1))) ?>
                                    </span>
                                <?php endif; ?>

                                <div class="student-name">
                                    <?= e($student["name"]) ?>
                                </div>

                                <div class="muted">
                                    <?= e($student["email"]) ?>
                                </div>
                            </td>

                            <td><?= e($student["roll_number"]) ?></td>

                            <td>
                                <span class="badge">
                                    <?= e($student["course"]) ?>
                                </span>
                            </td>

                            <td>📁 <?= (int) $student["file_count"] ?> files</td>

                            <td>
                                <div class="actions">
                                    <a
                                        href="view_student.php?id=<?= (int) $student["id"] ?>"
                                        class="btn btn-success"
                                    >View</a>

                                    <a
                                        href="edit_student.php?id=<?= (int) $student["id"] ?>"
                                        class="btn btn-warning"
                                    >Edit</a>

                                    <form
                                        method="POST"
                                        action="delete_student.php"
                                        onsubmit="return confirm('Delete this student and all associated files?');"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $student["id"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <div class="icon">🎓</div>
                <h3>No Students Found</h3>

                <p>
                    <?= $search !== ""
                        ? "Try a different search term."
                        : "Start building your student directory by adding a record." ?>
                </p>

                <a href="add_student.php" class="btn btn-primary">
                    Add Your First Student
                </a>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer>© 2026 EduAdmin | Student Management System</footer>

</body>
</html>