<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

verifyCsrf();

$studentId = filter_input(
    INPUT_POST,
    "student_id",
    FILTER_VALIDATE_INT
);

if (!$studentId || $studentId < 1) {
    http_response_code(400);
    exit("Invalid student ID.");
}

$stmt = $pdo->prepare("SELECT id FROM students WHERE id = ?");
$stmt->execute([$studentId]);

if (!$stmt->fetch()) {
    http_response_code(404);
    exit("Student not found.");
}

if (
    !isset($_FILES["file"]) ||
    !is_array($_FILES["file"])
) {
    setFlash("Please select a file.", "error");
    redirect("view_student.php?id=" . $studentId);
}

$file = $_FILES["file"];

if (is_array($file["name"])) {
    setFlash("Invalid file upload.", "error");
    redirect("view_student.php?id=" . $studentId);
}

if ($file["error"] !== UPLOAD_ERR_OK) {
    $messages = [
        UPLOAD_ERR_INI_SIZE => "File exceeds the server upload limit.",
        UPLOAD_ERR_FORM_SIZE => "File exceeds the permitted form size.",
        UPLOAD_ERR_PARTIAL => "The file was only partially uploaded.",
        UPLOAD_ERR_NO_FILE => "Please choose a file.",
        UPLOAD_ERR_NO_TMP_DIR => "Server temporary directory is missing.",
        UPLOAD_ERR_CANT_WRITE => "Server could not write the uploaded file.",
        UPLOAD_ERR_EXTENSION => "A server extension stopped the upload."
    ];

    $message = $messages[$file["error"]]
        ?? "An unknown upload error occurred.";

    setFlash($message, "error");
    redirect("view_student.php?id=" . $studentId);
}

$maxSize = 2 * 1024 * 1024;

if ($file["size"] <= 0 || $file["size"] > $maxSize) {
    setFlash("File must be greater than 0 bytes and no larger than 2 MB.", "error");
    redirect("view_student.php?id=" . $studentId);
}

if (
    !is_uploaded_file($file["tmp_name"]) ||
    !is_file($file["tmp_name"])
) {
    setFlash("Invalid uploaded file.", "error");
    redirect("view_student.php?id=" . $studentId);
}

$originalName = basename($file["name"]);

if (
    $originalName === "" ||
    strlen($originalName) > 255
) {
    setFlash("Invalid filename.", "error");
    redirect("view_student.php?id=" . $studentId);
}

$extension = strtolower(
    pathinfo($originalName, PATHINFO_EXTENSION)
);

$allowedExtensions = [
    "jpg" => "image/jpeg",
    "jpeg" => "image/jpeg",
    "png" => "image/png",
    "pdf" => "application/pdf"
];

if (!isset($allowedExtensions[$extension])) {
    setFlash("Only JPG, JPEG, PNG and PDF files are allowed.", "error");
    redirect("view_student.php?id=" . $studentId);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file["tmp_name"]);

if (
    $mime === false ||
    $mime !== $allowedExtensions[$extension]
) {
    setFlash("File content does not match its extension.", "error");
    redirect("view_student.php?id=" . $studentId);
}

$uploadBase = __DIR__ . "/uploads";

$profileDirectory = $uploadBase . "/profiles";
$documentDirectory = $uploadBase . "/documents";

foreach ([$profileDirectory, $documentDirectory] as $directory) {
    if (
        !is_dir($directory) &&
        !mkdir($directory, 0750, true) &&
        !is_dir($directory)
    ) {
        error_log("Unable to create upload directory: " . $directory);

        setFlash("Server could not prepare the upload directory.", "error");
        redirect("view_student.php?id=" . $studentId);
    }
}

$isImage = strpos($mime, "image/") === 0;

$targetDirectory = $isImage
    ? $profileDirectory
    : $documentDirectory;

$relativeDirectory = $isImage
    ? "uploads/profiles"
    : "uploads/documents";

/*
 * Generate a unique filename.
 * Never use the original filename as the stored filename.
 */
$storedName = bin2hex(random_bytes(16)) . "." . $extension;

$targetPath = $targetDirectory . "/" . $storedName;
$relativePath = $relativeDirectory . "/" . $storedName;

if (file_exists($targetPath)) {
    setFlash("Filename collision detected. Please try again.", "error");
    redirect("view_student.php?id=" . $studentId);
}

if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
    setFlash("Unable to save the uploaded file.", "error");
    redirect("view_student.php?id=" . $studentId);
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO student_files
        (
            student_id,
            original_name,
            stored_name,
            file_path,
            file_type,
            file_size
        )
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $studentId,
        $originalName,
        $storedName,
        $relativePath,
        $mime,
        (int) filesize($targetPath)
    ]);

    setFlash("File uploaded successfully!");

} catch (Throwable $e) {
    /*
     * If metadata insertion fails, remove the physical file
     * to avoid leaving an untracked upload behind.
     */
    if (is_file($targetPath)) {
        unlink($targetPath);
    }

    error_log($e->getMessage());

    setFlash("File could not be registered in the database.", "error");
}

redirect("view_student.php?id=" . $studentId);