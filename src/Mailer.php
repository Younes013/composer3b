<?php
namespace App;
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;
 
class Mailer
{
    private PHPMailer $mail;
 
    public function __construct()
    {
 
           // 🔹 Laad de .env-waarden
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../'); // gaat naar de root van klachtverwerking
        $dotenv->load();
 
 
        $this->mail = new PHPMailer(true);
 
 
 
        // Configuratie voor mailserver (pas aan naar jouw settings!)
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.example.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'jouwmail@example.com';
        $this->mail->Password = 'jouw-wachtwoord';
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;
 
        $this->mail->setFrom('jouwmail@example.com', 'Klachtenservice');
        $this->mail->addCC('jouwmail@example.com'); // jezelf in cc
    }
 
    public function sendComplaint(string $to, string $name, string $complaint): bool
    {
        try {
            $this->mail->addAddress($to, $name);
            $this->mail->Subject = 'Uw klacht is in behandeling';
            $this->mail->Body = "Beste {$name},\n\n"
                              . "Wij hebben uw klacht ontvangen.\n\n"
                              . "Uw gegevens:\n"
                              . "Naam: {$name}\n"
                              . "E-mail: {$to}\n"
                              . "Omschrijving klacht:\n{$complaint}\n\n"
                              . "Met vriendelijke groet,\nKlachtenservice";
 
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Mailer Exception: " . $e->getMessage());
             return false;
}
 
    }
   
}       