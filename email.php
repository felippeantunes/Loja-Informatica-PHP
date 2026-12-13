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

        // Carregar configuração SMTP do Mailtrap de forma segura
        $caminhoConfigSMTP = 'C:/xampp/privado/mailtrap.php';

        if (!is_file($caminhoConfigSMTP)) {
            error_log('Configuração SMTP em falta: ' . $caminhoConfigSMTP);
            return false;
        }

        $configuracaoSMTP = require $caminhoConfigSMTP;

        if (
            !is_array($configuracaoSMTP) ||
            empty($configuracaoSMTP['username']) ||
            empty($configuracaoSMTP['password'])
        ) {
            error_log('Configuração SMTP inválida em: ' . $caminhoConfigSMTP);
            return false;
        }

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
