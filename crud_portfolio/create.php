<?php
include 'conexao.php';
$conn->query("INSERT INTO usuarios (nome, email, senha) VALUES ('Lucas', 'lucas@claretiano.com', '123')");
?>