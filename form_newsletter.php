<?php

$host = "mail.biazottosolutions.com.br";
$port = "587";
$username = "comercial@biazottosolutions.com.br";
$password = "2bzt3!c0m";


$assunto = "Newsletter do site";
$email = $_POST['email'];
$mensagem = "Você recebeu uma solicitação de NewsLetter";
$nome = "NewsLetter do site"

$to = "comercial@biazottosolutions.com.br";

require '../PHPMailer/PHPMailerAutoload.php';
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
$mail->Assunto = 'Contato via NewsLetter do site';

$mail->msgHTML('
<strong> Você recebeu uma solicitação de cadastro do Seguinte email para o grupo de NewsLetter.</strong>
<p>
<strong>Mensagem:</strong></p>
<b>Nome:</b> '.$nome.'</p>
<b>E-Mail:</b> '.$email.'</p>
<br>

<hr>');



$mail->AddAddress($to);

if ($mail->Send()) {
   echo 'Enviado com sucesso';
} else {
   echo 'Erro: '.$mail->ErrorInfo;
}