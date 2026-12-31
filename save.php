<?php
$host = "fdb1029.awardspace.net";
$dbUser = "4809796_aict";
$dbPass = "Aictproject@12";
$dbName = "4809796_aict";

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fullName = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";

$errorMessage = "";
$savedAt = "";

if ($fullName === "" || $email === "" || $phone === "" || $password === "") {
    $errorMessage = "Please fill in all fields.";
} else {
    $conn = new mysqli($host, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        $errorMessage = "Database connection failed: " . $conn->connect_error;
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO submissions (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $fullName, $email, $phone, $passwordHash);

        if ($stmt->execute()) {
            $savedAt = date("Y-m-d H:i:s");
        } else {
            $errorMessage = "Could not save record: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Summary Invoice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container" id="invoiceCard">
        <?php if ($errorMessage !== ""): ?>
            <h2>Submission Error</h2>
            <p class="subtitle"><?php echo e($errorMessage); ?></p>
            <div class="button-group">
                <a href="index.html" class="btn back-btn">Back to Login</a>
            </div>
        <?php else: ?>
            <div class="invoice-header">
                <h2>User Summary Invoice</h2>
                <p id="dateDisplay"><?php echo e($savedAt); ?></p>
            </div>

            <div class="invoice-body">
                <div class="row">
                    <span class="label">Full Name:</span>
                    <span class="value" id="showName"><?php echo e($fullName); ?></span>
                </div>
                <div class="row">
                    <span class="label">Email:</span>
                    <span class="value" id="showEmail"><?php echo e($email); ?></span>
                </div>
                <div class="row">
                    <span class="label">Phone:</span>
                    <span class="value" id="showPhone"><?php echo e($phone); ?></span>
                </div>
                <div class="row">
                    <span class="label">Password:</span>
                    <span class="value" id="showPassword">•••••••• (Hashed in SQL)</span>
                </div>
                <div class="row">
                    <span class="label">Status:</span>
                    <span class="value status-badge">Saved to SQL</span>
                </div>
            </div>

            <div class="button-group">
                <button type="button" onclick="window.print()" class="btn print-btn">Print Invoice</button>
                <a href="index.html" class="btn back-btn">Back to Login</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>