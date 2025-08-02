<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendPasswordResetEmail($email, $resetLink) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 2;  // Enable verbose debug output
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'medanas.missoum@gmail.com';
        $mail->Password = 'ghly owml kddd ylls';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('medanas.missoum@gmail.com', 'Urbain_foot');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';  // Set UTF-8 encoding
        $mail->Subject = 'Password Reset Request - Urbain_foot';
        
        $mailContent = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .button { 
                    background-color: #ff6b00; 
                    color: white; 
                    padding: 12px 24px; 
                    text-decoration: none; 
                    border-radius: 5px; 
                    display: inline-block; 
                    margin: 20px 0;
                }
                .footer { font-size: 12px; color: #666; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>Password Reset Request</h2>
                <p>Hello,</p>
                <p>We received a request to reset your password. Click the button below to create a new password:</p>
                <p><a href="' . $resetLink . '" class="button">Reset Password</a></p>
                <p>If you did not request this password reset, please ignore this email.</p>
                <p>This link will expire in 1 hour for security reasons.</p>
                <div class="footer">
                    <p>This is an automated message, please do not reply.</p>
                    <p>&copy; ' . date("Y") . ' Urbain_foot. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';

        $mail->Body = $mailContent;
        $mail->AltBody = 'Click the following link to reset your password: ' . $resetLink;

        if (!$mail->send()) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
            return false;
        }
        return true;
    } catch (Exception $e) {
        error_log("Mail Exception: " . $e->getMessage());
        return false;
    }
}

function sendReservationEmail($email, $subject, $message) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'medanas.missoum@gmail.com';
        $mail->Password = 'ghly owml kddd ylls';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('medanas.missoum@gmail.com', 'Urbain_foot');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        
        $mailContent = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { color: #ff6b00; font-size: 24px; margin-bottom: 20px; }
                .content { background-color: #f9f9f9; padding: 20px; border-radius: 5px; }
                .footer { font-size: 12px; color: #666; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">Urbain_foot - Réservation</div>
                <div class="content">
                    ' . nl2br($message) . '
                </div>
                <div class="footer">
                    <p>Merci de votre confiance.</p>
                    <p>&copy; ' . date("Y") . ' Urbain_foot. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>';

        $mail->Body = $mailContent;
        $mail->AltBody = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?> 