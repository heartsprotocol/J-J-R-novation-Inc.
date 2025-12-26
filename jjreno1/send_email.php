<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$telephone = isset($_POST['telephone']) ? trim($_POST['telephone']) : '';
$adresse = isset($_POST['adresse']) ? trim($_POST['adresse']) : '';
$type = isset($_POST['type']) ? trim($_POST['type']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

if (empty($nom) || empty($email) || empty($telephone) || empty($type) || empty($description)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Adresse email invalide']);
    exit;
}

$to = 'J.J.RENOS@hotmail.com';
$subject = 'Nouvelle demande d\'estimation - ' . $nom;

$message = "
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; margin-top: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #2c3e50; }
        .value { margin-top: 5px; padding: 10px; background: white; border-left: 3px solid #3498db; }
        .footer { margin-top: 20px; text-align: center; color: #7f8c8d; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>Nouvelle demande d'estimation</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <div class='label'>Nom complet:</div>
                <div class='value'>" . htmlspecialchars($nom) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>Courriel:</div>
                <div class='value'>" . htmlspecialchars($email) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>Téléphone:</div>
                <div class='value'>" . htmlspecialchars($telephone) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>Adresse du projet:</div>
                <div class='value'>" . (empty($adresse) ? 'Non spécifiée' : htmlspecialchars($adresse)) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>Type de rénovation:</div>
                <div class='value'>" . htmlspecialchars($type) . "</div>
            </div>
            
            <div class='field'>
                <div class='label'>Description du projet:</div>
                <div class='value'>" . nl2br(htmlspecialchars($description)) . "</div>
            </div>
        </div>
        <div class='footer'>
            <p>Ce message a été envoyé depuis le formulaire de contact de J&J Rénovation Inc.</p>
            <p>Date: " . date('d/m/Y à H:i') . "</p>
        </div>
    </div>
</body>
</html>
";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: J.J.RENOS@hotmail.com" . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

$mail_sent = mail($to, $subject, $message, $headers);

if ($mail_sent) {
    $client_subject = "Confirmation de votre demande - J&J Rénovation Inc.";
    $client_message = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>Merci pour votre demande, " . htmlspecialchars($nom) . " !</h2>
        <p>Nous avons bien reçu votre demande d'estimation pour votre projet de <strong>" . htmlspecialchars($type) . "</strong>.</p>
        <p>Notre équipe vous contactera dans les plus brefs délais au numéro <strong>" . htmlspecialchars($telephone) . "</strong>.</p>
        <hr>
        <p style='color: #7f8c8d; font-size: 12px;'>J&J Rénovation Inc.<br>
        Téléphone: (263) 382-4336<br>
        Email: J.J.RENOS@hotmail.com<br>
        RBQ: 5967-5988-01</p>
    </body>
    </html>
    ";
    $client_headers = "MIME-Version: 1.0" . "\r\n";
    $client_headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $client_headers .= "From: J.J.RENOS@hotmail.com" . "\r\n";
    
    mail($email, $client_subject, $client_message, $client_headers);
    
    echo json_encode(['success' => true, 'message' => 'Email envoyé avec succès']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi de l\'email']);
}
?>