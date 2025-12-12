<?php

$conn = new PDO('mysql:host=191.252.134.99;dbname=bzt_site','bzt_user1','bzt!fdg457564!');
$conn->exec("SET CHARACTER SET utf8");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (!$conn) {echo "Não foi possível conectar ao banco MySQL."; exit;}
else {echo "Parabéns!! A conexão ao banco de dados ocorreu normalmente!.";}
mysql_close();

?>