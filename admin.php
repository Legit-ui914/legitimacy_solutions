<?php
session_start();

// ===== Admin & Database Configuration =====
$adminPassword = "Legitimate2026!"; // Default login password

$host = "localhost";
$dbname = "legitimate_solutions_db";
$username = "root";
$password = "";

// If you changed MySQL to port 3307 earlier, uncomment the line below and comment out the one under it:
// $dsn = "mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4";
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// ===== Handle Logout =====
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ===== Handle Login =====
$loginError = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["admin_pass"])) {
    if ($_POST["admin_pass"] === $adminPassword) {
        $_SESSION["is_admin"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $loginError = "Incorrect password. Please try again.";
    }
}

$isAuthenticated = !empty($_SESSION["is_admin"]);
$applications = [];
$dbError = "";

// ===== Fetch Applications if Logged In =====
if ($isAuthenticated) {
    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $stmt = $pdo->query("SELECT * FROM job_applications ORDER BY submitted_at DESC");
        $applications = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = "Database connection error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Legitimate Solutions</title>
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
            <a href="join.html">Join Us</a>
        </nav>
    </header>

    <main>
        <div class="page-container">
            <?php if (!$isAuthenticated): ?>
                <h2 class="page-title">Admin Login</h2>
                <p class="page-subtitle">Enter your password to view submitted job applications.</p>
                <hr>

                <?php if ($loginError): ?>
                    <div class="error-banner"><?= htmlspecialchars($loginError) ?></div>
                <?php endif; ?>

                <form class="application-form" method="post" action="admin.php">
                    <div class="form-row">
                        <label class="form-label" for="admin-pass">Password</label>
                        <input type="password" id="admin-pass" name="admin_pass" placeholder="Enter admin password" required autofocus>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Unlock Dashboard</button>
                    </div>
                </form>

            <?php else: ?>
                <div class="admin-header">
                    <div>
                        <h2 class="page-title">Job Applications (<?= count($applications) ?>)</h2>
                        <p class="page-subtitle">Review candidate submissions and download attached resumes.</p>
                    </div>
                    <a href="admin.php?logout=1" class="btn btn-secondary" style="text-decoration: none;">Log Out</a>
                </div>
                <hr>

                <?php if ($dbError): ?>
                    <div class="error-banner"><?= htmlspecialchars($dbError) ?></div>
                <?php elseif (empty($applications)): ?>
                    <p>No job applications have been submitted yet.</p>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Full Name</th>
                                    <th>ID Number</th>
                                    <th>Email</th>
                                    <th>County</th>
                                    <th>Specialization</th>
                                    <th>Exp.</th>
                                    <th>Current Employer</th>
                                    <th>Resume</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td><?= htmlspecialchars(date("M j, Y", strtotime($app["submitted_at"]))) ?></td>
                                        <td><strong><?= htmlspecialchars($app["full_name"]) ?></strong></td>
                                        <td><?= htmlspecialchars($app["id_number"]) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($app["email"]) ?>" class="resume-link"><?= htmlspecialchars($app["email"]) ?></a></td>
                                        <td><?= htmlspecialchars($app["county"]) ?></td>
                                        <td><span class="badge-spec"><?= htmlspecialchars(str_replace("_", " ", $app["specialization"])) ?></span></td>
                                        <td><?= (int)$app["experience_years"] ?> yrs</td>
                                        <td>
                                            <?php if ($app["currently_employed"] === "yes"): ?>
                                                <?= htmlspecialchars($app["company_name"] ?: "Yes") ?>
                                            <?php else: ?>
                                                Not employed
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= htmlspecialchars($app["resume_path"]) ?>" target="_blank" class="resume-link">Download</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Legitimate Solutions. All rights reserved. | Chuka, Kenya</p>
    </footer>
</body>
</html>
