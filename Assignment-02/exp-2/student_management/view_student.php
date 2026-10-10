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

$stmt = $pdo->prepare(
    "SELECT * FROM student_files
     WHERE student_id = ?
     ORDER BY uploaded_at DESC, id DESC"
);

$stmt->execute([$id]);
$files = $stmt->fetchAll();

$profile = null;

foreach ($files as $file) {
    if (strpos($file["file_type"], "image/") === 0) {
        $profile = $file;
        break;
    }
}

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div>
        <h2>🎓 EduAdmin</h2>
        <p>Student profile and documents</p>
    </div>

    <nav class="nav-links">
        <a href="index.php">🏠 Dashboard</a>
        <a href="add_student.php">➕ Add Student</a>
    </nav>
</header>

<main class="container">

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash["type"]) ?>">
            <?= e($flash["message"]) ?>
        </div>
    <?php endif; ?>

    <div class="page-heading">
        <h1>👤 Student Profile</h1>
        <p>View student information and manage uploaded documents.</p>
    </div>

    <div class="profile-layout">

        <section class="card profile-card">

            <?php if ($profile): ?>

                <img
                    src="<?= e($profile["file_path"]) ?>"
                    alt="Student profile image"
                    class="profile-image"
                >

            <?php else: ?>

                <div class="profile-placeholder">🎓</div>

            <?php endif; ?>

            <h2><?= e($student["name"]) ?></h2>

            <p><?= e($student["roll_number"]) ?></p>

            <p>
                <span class="badge"><?= e($student["course"]) ?></span>
            </p>

            <div class="form-actions" style="justify-content:center;">

                <a
                    href="edit_student.php?id=<?= $id ?>"
                    class="btn btn-warning"
                >✏️ Edit Profile</a>

                <a
                    href="index.php"
                    class="btn btn-secondary"
                >Dashboard</a>

            </div>

        </section>

        <section class="card">

            <div class="card-heading">
                <h2>📋 Personal Information</h2>
            </div>

            <div class="detail-row">
                <strong>Student Name</strong>
                <span><?= e($student["name"]) ?></span>
            </div>

            <div class="detail-row">
                <strong>Roll Number</strong>
                <span><?= e($student["roll_number"]) ?></span>
            </div>

            <div class="detail-row">
                <strong>Email Address</strong>
                <span><?= e($student["email"]) ?></span>
            </div>

            <div class="detail-row">
                <strong>Phone Number</strong>
                <span><?= e($student["phone"] ?: "Not provided") ?></span>
            </div>

            <div class="detail-row">
                <strong>Course</strong>
                <span><?= e($student["course"]) ?></span>
            </div>

            <div class="detail-row">
                <strong>Registered On</strong>
                <span><?= e($student["created_at"]) ?></span>
            </div>

        </section>

    </div>

    <section class="card">

        <div class="card-heading">
            <h2>📁 Uploaded Files (<?= count($files) ?>)</h2>
        </div>

        <?php if (count($files) > 0): ?>

            <div class="file-list">

                <?php foreach ($files as $file): ?>

                    <article class="file-card">

                        <?php if (strpos($file["file_type"], "image/") === 0): ?>

                            <img
                                src="<?= e($file["file_path"]) ?>"
                                alt="Uploaded student image"
                            >

                        <?php else: ?>

                            <div class="file-icon">📄</div>

                        <?php endif; ?>

                        <h4><?= e($file["original_name"]) ?></h4>

                        <p>
                            File type: <?= e($file["file_type"]) ?><br>

                            File size:
                            <?= number_format($file["file_size"] / 1024, 2) ?>
                            KB<br>

                            Uploaded:
                            <?= e($file["uploaded_at"]) ?>
                        </p>

                        <a
                            href="download.php?id=<?= (int) $file["id"] ?>"
                            class="btn btn-primary"
                        >⬇️ Open / Download</a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <div class="icon">📂</div>
                <h3>No Documents Uploaded</h3>
                <p>Upload a profile image, ID proof or certificate below.</p>
            </div>

        <?php endif; ?>

        <div class="upload-panel">

            <h3>📤 Upload New Document</h3>

            <form
                action="upload_file.php"
                method="POST"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <input
                    type="hidden"
                    name="student_id"
                    value="<?= $id ?>"
                >

                <div class="form-group">

                    <label for="file">Choose Image or Document *</label>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                    >

                    <small class="upload-help">
                        Allowed: JPG, JPEG, PNG and PDF. Maximum size: 2 MB.
                        Each upload receives a unique server-generated filename.
                    </small>

                </div>

                <button type="submit" class="btn btn-primary">
                    Upload File
                </button>

            </form>

        </div>

    </section>

</main>

<footer>© 2026 EduAdmin</footer>

</body>
</html>