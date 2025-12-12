<?php

$host = "mail.biazottosolutions.com.br";
$port = "587";
$username = "comercial@biazottosolutions.com.br";
$password = "2bzt3!c0m";

$nome = $_POST['nome'];
$assunto = $_POST['assunto'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$mensagem = $_POST['mensagem'];

$to = "comercial@biazottosolutions.com.br";

require 'PHPMailer/PHPMailerAutoload.php';
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->CharSet = 'UTF-8';
$mail->Host = $host;
$mail->SMTPDebug = 0;
$mail->SMTPAuth = true;
$mail->Port = $port;
$mail->Username = $username;
$mail->Password = $password;
$mail->SetFrom('comercial@biazottosolutions.com.br', $nome);
$mail->addReplyTo($email, $nome);
$mail->Assunto = 'Contato via site';

$mail->msgHTML('
<strong> Mensagem recebida via formulario inicial do site.</strong>
<p>
<strong>Mensagem:</strong></p>
<b>Nome:</b> '.$nome.'</p>
<b>Assunto:</b> '.$assunto.'</p>
<b>E-Mail:</b> '.$email.'</p>
<b>WhatsApp / Telefone:</b> '.$telefone.'</p></p>
<b>Mensagem:</b> '.$mensagem.'</p></p>
<br>

<hr>');



$mail->AddAddress($to);

if ($mail->Send()) {
   echo 'Enviado com sucesso';
} else {
   echo 'Erro: '.$mail->ErrorInfo;
}