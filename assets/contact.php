<?php
// Inclusion de PHPMailer
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require __DIR__ . '/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Initialisation
$message = "";

// Traitement du formulaire
if (isset($_POST['envoyer'])) {

    // Honeypot anti-spam
    if (!empty($_POST['website'])) {
        die("Spam détecté.");
    }

    // Nettoyage des entrées
    $nom = isset($_POST['nom']) ? strip_tags(trim($_POST['nom'])) : '';
    $email = isset($_POST['email']) ? strip_tags(trim($_POST['email'])) : '';
    $objet = isset($_POST['objet']) ? strip_tags(trim($_POST['objet'])) : '';
    $messageContact = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

    // Validation
    if (!empty($nom) && !empty($email) && !empty($objet) && !empty($messageContact)) {

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            // Protection anti-injection
            if (preg_match("/[\r\n]/", $nom) || preg_match("/[\r\n]/", $email)) {
                $message = '<p class="messagErreur">Tentative d’injection détectée.</p>';
            } else {
                try {
                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // ou smtp.office365.com
                    $mail->SMTPAuth = true;
                    $mail->Username = 'kumanehemie@gmail.com'; // à remplacer
                    $mail->Password = 'ohdf ttjb akgo prpd'; // à remplacer
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;

                    $mail->setFrom($email, $nom);
                    $mail->addAddress('kumanehemie@gmail.com', 'NEC S.A.R.L.');
                    $mail->addReplyTo($email, $nom);
                    $mail->isHTML(true);
                    $mail->Subject = $objet;
                    $mail->Body = "
                        <h2>📩 Nouveau message depuis le formulaire NEC</h2>
                        <p><strong>Nom :</strong> {$nom}</p>
                        <p><strong>Email :</strong> {$email}</p>
                        <p><strong>Objet :</strong> {$objet}</p>
                        <p><strong>Message :</strong><br>" . nl2br($messageContact) . "</p>
                    ";

                    $mail->send();
                    $message = '<p class="messagSucces">Votre message a bien été envoyé !</p>';
                } catch (Exception $e) {
                    $message = '<p class="messagErreur">Erreur lors de l’envoi : ' . $mail->ErrorInfo . '</p>';
                }
            }
        } else {
            $message = '<p class="messagErreur">Adresse email invalide.</p>';
        }
    } else {
        $message = '<p class="messagErreur">Veuillez remplir tous les champs.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Contact - NEC</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
  <div class="container">
    <?= $message ?>
    <a href="../index.html">← Retour au site</a>
  </div>
</body>
</html>