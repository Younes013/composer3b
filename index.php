<?php
require __DIR__ . '/vendor/autoload.php';

use App\Mailer;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

// Logboek instellen
$log = new Logger('klachten_logger');
$log->pushHandler(new StreamHandler(__DIR__ . '/logs/klachten.log', Logger::DEBUG));

$success = null;
$name = $email = $complaint = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $complaint = trim($_POST['complaint'] ?? '');

        if ($name && $email && $complaint) {
            // Mailer instantie aanmaken (zorg dat App\Mailer goed geconfigureerd is)
            $mailer = new Mailer();
            $success = $mailer->sendComplaint($email, $name, $complaint);

            // Log succesvolle verzending
            if ($success) {
                $log->info('Nieuwe klacht ontvangen', [
                    'naam' => $name,
                    'email' => $email,
                    'klacht' => $complaint,
                    'tijd' => date('Y-m-d H:i:s')
                ]);
            } else {
                $log->warning('Klantgegevens ontvangen maar verzenden mislukt', [
                    'naam' => $name,
                    'email' => $email,
                    'klacht' => $complaint,
                    'tijd' => date('Y-m-d H:i:s')
                ]);
            }
        } else {
            $success = false;
        }
    }
} catch (Exception $e) {
    $success = false;
    $log->error('Fout bij verzenden e-mail', [
        'error' => $e->getMessage(),
        'naam' => $name,
        'email' => $email,
        'tijd' => date('Y-m-d H:i:s')
    ]);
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