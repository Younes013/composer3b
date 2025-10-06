<?php
require __DIR__ . '/vendor/autoload.php';
 
var_dump(file_exists(__DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php'));
 
use App\Mailer;
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
 
 
// require 'path/to/PHPMailer/src/Exception.php';
// require 'path/to/PHPMailer/src/PHPMailer.php';
// require 'path/to/PHPMailer/src/SMTP.php';
 
$success = null;
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $complaint = trim($_POST['complaint'] ?? '');
 
    if ($name && $email && $complaint) {
        $mailer = new Mailer();
        $success = $mailer->sendComplaint($email, $name, $complaint);
    } else {
        $success = false;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Klachtenformulier</title>
</head>
<body>
    <h1>Dien uw klacht in</h1>
    <?php if ($success === true): ?>
        <p style="color:green;">Uw klacht is succesvol verzonden!</p>
    <?php elseif ($success === false): ?>
        <p style="color:red;">Er is een fout opgetreden bij het verzenden.</p>
    <?php endif; ?>
 
    <form method="post">
        <label>Naam:<br>
            <input type="text" name="name" required>
        </label><br><br>
 
        <label>Email:<br>
            <input type="email" name="email" required>
        </label><br><br>
 
        <label>Omschrijving klacht:<br>
            <textarea name="complaint" rows="5" cols="30" required></textarea>
        </label><br><br>
 
        <button type="submit">Versturen</button>
    </form>
</body>
</html>