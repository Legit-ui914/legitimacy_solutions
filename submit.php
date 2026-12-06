<?php
// Database configuration (default XAMPP credentials)
$host = "localhost";
$dbname = "legitimate_solutions_db";
$username = "root";
$password = ""; // Leave empty unless you set a MySQL password

// Note: If you changed MySQL to port 3307 earlier, use:
// $dsn = "mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4";
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$statusTitle = "";
$statusMessage = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Collect and sanitize text inputs
    $fullName = trim($_POST["full_name"] ?? "");
    $idNumber = trim($_POST["id_number"] ?? "");
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $county = trim($_POST["county"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $experience = filter_var($_POST["experience"] ?? 0, FILTER_VALIDATE_INT);
    $currentlyEmployed = $_POST["currently_employed"] ?? "";
    $companyName = trim($_POST["company_name"] ?? "");

    if ($currentlyEmployed === "no" || $companyName === "") {
        $companyName = null;
    }

    // 2. Basic field validation
    if (
        empty($fullName) || empty($idNumber) || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($county) || empty($specialization) || $experience === false ||
        !in_array($currentlyEmployed, ["yes", "no"], true)
    ) {
        $statusTitle = "Incomplete Application";
        $statusMessage = "Please fill in all required fields with valid information and try again.";
    } elseif (!isset($_FILES["resume"]) || $_FILES["resume"]["error"] !== UPLOAD_ERR_OK) {
        $statusTitle = "Resume Upload Failed";
        $statusMessage = "Please attach a valid PDF or Word document before submitting.";
    } else {
        // 3. Validate resume file type and size (Max 5MB)
        $allowedExtensions = ["pdf", "doc", "docx"];
        $originalName = $_FILES["resume"]["name"];
        $fileSize = $_FILES["resume"]["size"];
        $fileTmpPath = $_FILES["resume"]["tmp_name"];
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExtensions, true)) {
            $statusTitle = "Invalid File Format";
            $statusMessage = "Only PDF, DOC, and DOCX files are accepted for resumes.";
        } elseif ($fileSize > 5 * 1024 * 1024) {
            $statusTitle = "File Too Large";
            $statusMessage = "Your resume exceeds the 5 MB maximum upload limit.";
        } else {
            // 4. Move uploaded resume to /uploads folder
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $safeName = preg_replace("/[^a-zA-Z0-9_-]/", "_", strtolower($fullName));
            $newFileName = $safeName . "_" . time() . "." . $fileExt;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destination)) {
                // 5. Insert record into MySQL
                try {
                    $pdo = new PDO($dsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ]);

                    $sql = "INSERT INTO job_applications 
                            (full_name, id_number, email, county, specialization, experience_years, currently_employed, company_name, resume_path)
                            VALUES (:full_name, :id_number, :email, :county, :specialization, :experience_years, :currently_employed, :company_name, :resume_path)";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ":full_name" => $fullName,
                        ":id_number" => $idNumber,
                        ":email" => $email,
                        ":county" => $county,
                        ":specialization" => $specialization,
                        ":experience_years" => $experience,
                        ":currently_employed" => $currentlyEmployed,
                        ":company_name" => $companyName,
                        ":resume_path" => $destination
                    ]);

                    $isSuccess = true;
                    $statusTitle = "Application Received";
                    $statusMessage = "Thank you, " . htmlspecialchars($fullName) . ". Your application and resume have been submitted successfully.";
                } catch (PDOException $e) {
                    $statusTitle = "Database Error";
                    $statusMessage = "Could not save your application right now. Please check your database connection.";
                }
            } else {
                $statusTitle = "Storage Error";
                $statusMessage = "Unable to save the uploaded file on the server.";
            }
        }
    }
} else {
    header("Location: join.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($statusTitle) ?> — Legitimate Solutions</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <header class="navbar">
        <a href="index.html" class="brand">
            <img id="logo" src="images/image_387e72d6.jpg" alt="Legitimate Solutions Logo">
            <h1 class="brand-title">Legitimate Solutions</h1>
        </a>
        <nav class="nav-links" aria-label="Primary Navigation">
            <a href="index.html">Home</a>
            <a href="services.html">Services</a>
            <a href="join.html" class="active">Join Us</a>
        </nav>
    </header>

    <main>
        <div class="page-container">
            <h2 class="page-title"><?= htmlspecialchars($statusTitle) ?></h2>
            <p class="page-subtitle"><?= $statusMessage ?></p>
            <hr>
            <div class="form-actions">
                <?php if ($isSuccess): ?>
                    <a href="index.html" class="btn btn-primary" style="text-decoration: none;">Return to Home</a>
                <?php else: ?>
                    <a href="join.html" class="btn btn-secondary" style="text-decoration: none;">Go Back to Form</a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Legitimate Solutions. All rights reserved. | Chuka, Kenya</p>
    </footer>
</body>
</html>
