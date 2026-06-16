<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ GET DATA
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $name       = $first_name . ' ' . $last_name;
    $email      = $_POST['email'];
    $phone      = $_POST['phone_no'];
    $country = $_POST['country_name'];
    $state   = $_POST['state_name'];
    $message    = $_POST['intro'];

    // ================= ADMIN MAIL =================
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'mbsecureedge.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'no-reply@mbsecureedge.com';
        $mail->Password   = 'LR!M;jzk$05WYRnO';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('no-reply@mbsecureedge.com', 'MB SecureEdge');
        $mail->addAddress('mehul@matrixbricks.com');
        $mail->addCC('kush@matrixbricks.com');
        $mail->addCC('ranjana@matrixbricks.com');
        

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission';

        $mail->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Contact Form</title>
            </head>
            <body style='margin:0; padding:0; background:#f4f6f9; font-family: Arial, sans-serif;'>
            
            <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f6f9; padding:20px 0;'>
                <tr>
                    <td align='center'>
            
                        <!-- Main Container -->
                        <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
            
                            <!-- Header -->
                            <tr>
                                <td style='background:white; padding:20px; text-align:center;'>
                                    <a href='https://mbsecureedge.com/' target='_blank'>
                                        <img src='https://mbsecureedge.com/images/home/logo.png' alt='Logo' style='max-height:60px;'>
                                    </a>
                                </td>
                            </tr>
            
                            <!-- Title -->
                            <tr>
                                <td style='padding:20px 30px; text-align:center;'>
                                    <h2 style='margin:0; color:#333;'>New Contact Form Submission</h2>
                                    <p style='color:#777; font-size:14px;'>You have received a new enquiry</p>
                                </td>
                            </tr>
            
                            <!-- Content -->
                            <tr>
                                <td style='padding:0 30px 20px 30px;'>
                                    <table width='100%' cellpadding='10' cellspacing='0' style='border-collapse:collapse;'>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold; width:30%;'>First Name</td>
                                            <td>$first_name</td>
                                        </tr>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>Last Name</td>
                                            <td>$last_name</td>
                                        </tr>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>Email</td>
                                            <td>$email</td>
                                        </tr>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>Phone</td>
                                            <td>$phone</td>
                                        </tr>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>Country</td>
                                            <td>$country</td>
                                        </tr>
            
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>State</td>
                                            <td>$state</td>
                                        </tr>
            
                                        " . (!empty(trim($message)) ? "
                                        <tr>
                                            <td style='background:#f8f9fa; font-weight:bold;'>Message</td>
                                            <td>$message</td>
                                        </tr>
                                        " : "") . "
            
                                    </table>
                                </td>
                            </tr>
            
                            <!-- Footer -->
                            <tr>
                                <td style='background:#f1f1f1; padding:15px 20px; text-align:center; font-size:12px; color:#666;'>
                                    <p style='margin:5px 0;'>&copy; ".date('Y')." MB SecureEdge. All rights reserved.</p>
                                    <p style='margin:5px 0;'>
                                        <a href='https://mbsecureedge.com/' style='color:#0d6efd; text-decoration:none;'>Visit Website</a>
                                    </p>
                                </td>
                            </tr>
            
                        </table>
            
                    </td>
                </tr>
            </table>
            
            </body>
            </html>
            ";
        $mail->send();

    } catch (Exception $e) {
        echo "Admin Mail Error: {$mail->ErrorInfo}";
    }

    // ================= USER MAIL =================
    $mail2 = new PHPMailer(true);

    try {
        $mail2->isSMTP();
        $mail2->Host       = 'mbsecureedge.com';
        $mail2->SMTPAuth   = true;
        $mail2->Username   = 'no-reply@mbsecureedge.com';
        $mail2->Password   = 'LR!M;jzk$05WYRnO';
        $mail2->SMTPSecure = 'tls';
        $mail2->Port       = 587;

        $mail2->setFrom('no-reply@mbsecureedge.com', 'MB SecureEdge');
        $mail2->addAddress($email, $name);

        $mail2->isHTML(true);
        $mail2->Subject = 'Thank you for contacting us';

       $mail2->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Thank You</title>
            </head>
            <body style='margin:0; padding:0; background:#f4f6f9; font-family: Arial, sans-serif;'>
            
            <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f6f9; padding:20px 0;'>
                <tr>
                    <td align='center'>
            
                        <!-- Main Container -->
                        <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
            
                            <!-- Header -->
                            <tr>
                                <td style='background:white; padding:20px; text-align:center;'>
                                    <a href='https://mbsecureedge.com/' target='_blank'>
                                        <img src='https://mbsecureedge.com/images/home/logo.png' alt='Logo' style='max-height:60px;'>
                                    </a>
                                </td>
                            </tr>
            
                            <!-- Greeting -->
                            <tr>
                                <td style='padding:25px 30px;'>
                                    <h2 style='margin:0; color:#333;'>Hello $name,</h2>
            
                                    <p style='color:#555; font-size:15px; line-height:1.6; margin-top:10px;'>
                                        Thank you for reaching out to us. We have successfully received your request.
                                    </p>
            
                                    <p style='color:#555; font-size:15px; line-height:1.6;'>
                                        Our team will review your enquiry and get in touch with you shortly.
                                    </p>
                                </td>
                            </tr>
            
                            <!-- CTA Button -->
                            <tr>
                                <td align='center' style='padding-bottom:20px;'>
                                    <a href='https://mbsecureedge.com/' 
                                       style='background:#0d6efd; color:#ffffff; padding:12px 25px; text-decoration:none; border-radius:5px; font-size:14px; display:inline-block;'>
                                       Visit Our Website
                                    </a>
                                </td>
                            </tr>
            
                            <!-- Footer -->
                            <tr>
                                <td style='background:#f1f1f1; padding:15px 20px; text-align:center; font-size:12px; color:#666;'>
                                    <p style='margin:5px 0;'>&copy; ".date('Y')." MB SecureEdge. All rights reserved.</p>
                                    <p style='margin:5px 0;'>This is an automated response. Please do not reply to this email.</p>
                                </td>
                            </tr>
            
                        </table>
            
                    </td>
                </tr>
            </table>
            
            </body>
            </html>
            ";
        $mail2->send();

        header("Location: thankyou.html");
        exit;

    } catch (Exception $e) {
        echo "User Mail Error: {$mail2->ErrorInfo}";
    }
}