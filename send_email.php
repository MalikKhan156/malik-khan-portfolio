<?php
// Error display ON (sirf testing ke liye)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

// Form data
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    die("All fields are required.");
}

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug  = 0; // 2 rakho to logs aayenge
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mubasshirali98765@gmail.com';   // ✅ Gmail ID
    $mail->Password   = 'hbkr jzrb zhly erjn';           // ✅ Gmail App Password (16-digit)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // ✅ SSL certificate verify bypass (local server ke liye)
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true
        )
    );

    // Recipients
    $mail->setFrom('mubasshirali98765@gmail.com', 'Portfolio Website'); 
    $mail->addAddress('mubasshirali98765@gmail.com'); 
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "📩 New Contact Form: " . $subject;
    $mail->Body    = "
        <h2>New Contact Message</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Subject:</strong> {$subject}</p>
        <p><strong>Message:</strong><br>{$message}</p>
    ";
    $mail->AltBody = "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message";

    // Send email
    if ($mail->send()) {
        echo "<script>alert('Message sent successfully!');window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Message could not be sent.');window.location.href='index.php';</script>";
    }

} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
