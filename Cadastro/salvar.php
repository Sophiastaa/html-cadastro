<?php

$servidor = "localhost";
$usuario = "root";
$senha = "alunolab";
$banco = "cadastro";

$conexao = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if ($conexao->connect_error) {
    die("ERRO DE CONEXÃO: " . $conexao->connect_error);
}

$nome = $_POST["nome"];

$sql = "INSERT INTO pessoas(nome)
        VALUES('$nome')";

if ($conexao->query($sql)) {
    echo "<h2>Nome Salvo!</h2>";
} else {
    echo "ERRO: " . $conexao->error;
}

$conexao->close();

?>