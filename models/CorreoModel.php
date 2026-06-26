<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

// Incluir PHPMailer
require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class CorreoModel {
    
    public function enviar($datos) {
        // CONFIGURACIÓN 
        $smtp_user = 'error403.hf@gmail.com';
        $smtp_pass = 'oqjg tgfz oowb gszf';
        
        $mail = new PHPMailer(true);
        
        try {

            // CONFIGURACIÓN DEL CORREO
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $smtp_user;
            $mail->Password = $smtp_pass;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Codificación UTF-8 para el correo
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            

            // DATOS DEL CORREO
            $mail->setFrom($smtp_user, 'PHPMailer - Sistema de Correo');
            $mail->addAddress($datos['to'], 'Destinatario');
            $mail->addReplyTo($smtp_user, 'PHPMailer - Sistema de Correo');

            $mail->isHTML(true);
            $mail->Subject = $datos['subject'];
            $mail->Body = nl2br($datos['message']);
            $mail->AltBody = strip_tags($datos['message']);
            
            // ADJUNTAR ARCHIVO
               if (isset($datos['adjunto']['tmp_name']) && $datos['adjunto']['error'] === UPLOAD_ERR_OK) {
                $mail->addAttachment(
                    $datos['adjunto']['tmp_name'],
                    $datos['adjunto']['name']
                );
            }
            

            // ENVIAR
            if ($mail->send()) {
                return [
                    'success' => true,
                    'message' => 'Correo enviado exitosamente'
                ];
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al enviar: ' . $mail->ErrorInfo
            ];
        }
    }
}
?>