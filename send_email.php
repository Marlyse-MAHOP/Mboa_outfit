
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Charge Composer autoload (télécharge PHPMailer via Composer)
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST["message"]));

    $mail = new PHPMailer(true);

    try {
        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // serveur SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mahopmarlyse0@gmail.com'; // ton email
        $mail->Password   = 'Bless05#'; // mot de passe ou app password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Destinataire et expéditeur
        $mail->setFrom($email, $name); // expéditeur = personne qui remplit le formulaire
        $mail->addAddress('mahopmarlyse0@gmail.com', 'Moi'); // où tu veux recevoir le message

        // Contenu
        $mail->isHTML(false);
        $mail->Subject = "Nouveau message depuis le formulaire de contact";
        $mail->Body    = "Nom: $name\nEmail: $email\n\nMessage:\n$message";

        $mail->send();
        echo "Merci ! Votre message a été envoyé.";
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi : {$mail->ErrorInfo}";
    }
} else {
    echo "Méthode non autorisée.";
}
?>  
