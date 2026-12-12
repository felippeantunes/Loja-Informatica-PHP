
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

function enviarEmail($destinatario, $nome, $assunto, $mensagemHtml)
{
    $mail = new PHPMailer(true);

    try {

        // Configuração SMTP do Mailtrap
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;

        // Preencher com os dados do Mailtrap
        $configuracaoSMTP = require 'C:/xampp/privado/mailtrap.php';

        $mail->Username = $configuracaoSMTP['username'];
        $mail->Password = $configuracaoSMTP['password'];

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 2525;

        // Dados do remetente
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('loja@exemplo.com', 'Loja de Informática');

        // Destinatário
        $mail->addAddress($destinatario, $nome);

        // Conteúdo do email
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body = $mensagemHtml;

        $mail->send();

        return true;
    } catch (Exception $e) {

        error_log('Erro ao enviar email: ' . $mail->ErrorInfo);

        return false;
    }
}
