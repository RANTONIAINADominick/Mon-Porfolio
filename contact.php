<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = htmlspecialchars($_POST['fisrtname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "dominickrantoniaina@gmail.com"; // 🔴 mets ton email ici
    $subject = "Nouveau message depuis ton site";

    $body = "Nom : $firstname $lastname\n";
    $body .= "Email : $email\n\n";
    $body .= "Message :\n$message";

    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Message envoyé avec succès !";
    } else {
        echo "Erreur lors de l'envoi.";
    }
}
?>