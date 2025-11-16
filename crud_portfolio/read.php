<?php
include 'conexao.php';
$res = $conn->query("SELECT * FROM usuarios");
while($r = $res->fetch_assoc()) echo $r["nome"]." - ".$r["email"]."<br>";
?>