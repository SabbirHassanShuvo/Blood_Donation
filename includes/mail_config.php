<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendResetEmail($email, $token)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = 'efae023eae5389';
        $mail->Password = '2f71a29eb70fb4';

        $mail->setFrom('no-reply@blooddonation.com', 'Blood Donation');
        $mail->addAddress($email);
        $mail->isHTML(true);

        $mail->Subject = 'Reset your password';
        $mail->Body = "
        <div style='font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 30px;'>
            <div style='max-width: 600px; margin: auto; background-color: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                <h2 style='color: #e74c3c;'>🔐 Blood Donation - Reset Password</h2>
                <p>Hi there,</p>
                <p>You recently requested to reset your password. Click the button below to proceed:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='http://localhost/Blood_Donation/reset_password.php?token=$token' style='background-color: #e74c3c; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: bold;'>Reset Password</a>
                </div>
                <p>If you didn’t request a password reset, you can ignore this email.</p>
                <p>Stay safe,<br><strong>Blood Donation Team</strong></p>
                <hr style='margin: 30px 0;'>
            </div>
        </div>
    ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
