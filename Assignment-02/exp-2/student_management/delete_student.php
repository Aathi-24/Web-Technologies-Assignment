<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

verifyCsrf();

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid student ID.");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id FROM students WHERE id = ? FOR UPDATE"
    );

    $stmt->execute([$id]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        setFlash("Student record not found.", "error");
        redirect("index.php");
    }

    $stmt = $pdo->prepare(
        "SELECT file_path
         FROM student_files
         WHERE student_id = ?"
    );

    $stmt->execute([$id]);
    $files = $stmt->fetchAll();

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE id = ?"
    );

    $stmt->execute([$id]);

    $pdo->commit();

    /*
     * The database deletion is complete.
     * Remove the corresponding physical files afterward.
     */
    $cleanupFailed = false;

    foreach ($files as $file) {
        $path = $file["file_path"];

        if (
            !preg_match(
                '/\Auploads\/(profiles|documents)\/[a-f0-9]{32}\.(jpg|jpeg|png|pdf)\z/',
                $path
            )
        ) {
            error_log("Skipped unexpected upload path during cleanup.");
            $cleanupFailed = true;
            continue;
        }

        $absolutePath = __DIR__ . "/" . $path;

        if (is_file($absolutePath) && !unlink($absolutePath)) {
            error_log("Failed to remove uploaded file: " . $absolutePath);
            $cleanupFailed = true;
        }
    }

    if ($cleanupFailed) {
        setFlash(
            "Student record deleted, but some physical files need cleanup.",
            "error"
        );
    } else {
        setFlash("Student record and associated files deleted successfully!");
    }

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    setFlash("Unable to delete the student record.", "error");
}

redirect("index.php");