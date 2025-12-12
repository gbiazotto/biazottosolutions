<?php

$host = "mail.wrlogistica.com.br";
$port = "587";
$username = "contato@wrlogistica.com.br";
$password = "WRlogistica@2020";


$cotacao = $_POST['cotacao'];
$tipo_carga = $_POST['tipo_carga'];

$nome = $_POST['nome'];
$empresa = $_POST['empresa'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$tipocarga = $_POST['tipocarga'];
$origem = $_POST['origem'];
$destino = $_POST['destino'];
$tipomercadoria = $_POST['tipomercadoria'];
$peso = $_POST['peso'];
$dimensoes = $_POST['dimensoes'];
$obs = $_POST['obs'];

$nome2 = $_POST['nome2'];
$empresa2 = $_POST['empresa2'];
$telefone2 = $_POST['telefone2'];
$email2 = $_POST['email2'];
$tipocarga2 = $_POST['tipocarga2'];
$origem2 = $_POST['origem2'];
$destino2 = $_POST['destino2'];
$tipomercadoria2 = $_POST['tipomercadoria2'];
$peso2 = $_POST['peso2'];
$dimensoes2 = $_POST['dimensoes2'];
$obs2 = $_POST['obs2'];

$nome3 = $_POST['nome3'];
$empresa3 = $_POST['empresa3'];
$telefone3 = $_POST['telefone3'];
$email3 = $_POST['email3'];
$obs3 = $_POST['obs3'];

$nome4 = $_POST['nome4'];
$empresa4 = $_POST['empresa4'];
$telefone4 = $_POST['telefone4'];
$email4 = $_POST['email4'];
$tipocarga4 = $_POST['tipocarga4'];
$origem4 = $_POST['origem4'];
$destino4 = $_POST['destino4'];
$quantidade4 = $_POST['quantidade4'];
$peso4 = $_POST['peso4'];
$dimensoes4 = $_POST['dimensoes4'];
$obs4 = $_POST['obs4'];

$to = "contato@wrlogistica.com.br";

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
$mail->SetFrom('contato@wrlogistica.com.br', $nome);
$mail->addReplyTo($email, $nome);
$mail->Assunto = 'Cotacao via site';

$mail->msgHTML('
<strong> Cotação recebida via formulario do site, verificar Grupo (1, 2, 3 ou 4) </strong>
<p>
<strong>Cotacao Maritimo:</strong></p>
<b>Nome:</b> '.$nome.'</p>
<b>E-Mail:</b> '.$email.'</p>
<b>Empresa:</b> '.$empresa.'</p></p>
<b>Telefone:</b> '.$telefone.'</p></p>
<b>Tipo de Carga:</b> '.$tipocarga.'</p>
<b>Porto de origem:</b> '.$origem.'</p>
<b>Porto de destino:</b> '.$destino.'</p>
<b>Tipo de Mercadoria:</b> '.$tipomercadoria.'</p>
<b>Peso:</b> '.$peso.'</p>
<b>Dimensões:</b> '.$dimensoes.'</p>
<b>Observações:</b> '.$obs.'</p>

<br>
<strong>Cotacao Aéreo:</strong> </p>
<b>Nome:</b> '.$nome2.' </p>
<b>E-Mail:</b> '.$email2.' </p>
<b>Empresa:</b> '.$empresa2.'</p></p>
<b>Telefone:</b> '.$telefone2.'</p></p>
<b>Tipo de Carga:</b> '.$tipocarga2.'</p>
<b>Aeroporto de origem:</b> '.$origem2.'</p>
<b>Aeroporto de destino:</b> '.$destino2.'</p>
<b>Quantidade:</b> '.$quantidade2.'</p>
<b>Peso:</b> '.$peso2.'</p>
<b>Observações:</b> '.$obs2.'</p>

<br>
<strong>Cotacao Desembaraço:</strong> </p>
<b>Nome:</b> '.$nome3.' </p>
<b>E-Mail:</b> '.$email3.' </p>
<b>Empresa:</b> '.$empresa3.'</p></p>
<b>Telefone:</b> '.$telefone3.'</p></p>
<b>Observações:</b> '.$obs3.'</p>

<br>
<strong>Cotacao Aéreo:</strong> </p>
<b>Nome:</b> '.$nome4.' </p>
<b>E-Mail:</b> '.$email4.' </p>
<b>Empresa:</b> '.$empresa4.'</p></p>
<b>Telefone:</b> '.$telefone4.'</p></p>
<b>Tipo de Carga:</b> '.$tipocarga4.'</p>
<b>Aeroporto de origem:</b> '.$origem4.'</p>
<b>Aeroporto de destino:</b> '.$destino4.'</p>
<b>Quantidade:</b> '.$quantidade4.'</p>
<b>Peso:</b> '.$peso4.'</p>
<b>Observações:</b> '.$obs4.'</p>

<hr>');



$mail->AddAddress($to);

if ($mail->Send()) {
   echo 'Enviado com sucesso';
} else {
   echo 'Erro: '.$mail->ErrorInfo;
}