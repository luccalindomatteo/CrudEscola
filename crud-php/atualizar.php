<?php
include 'conexao.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$ra = $_POST['ra'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];

$sql = "UPDATE alunos SET 
        nome='$nome',
        idade='$idade',
        ra='$ra',
        cpf='$cpf',
        email='$email'
        WHERE id='$id'";

if ($conn->query($sql)) {
    header("Location: listar.php");
} else {
    echo "Erro: " . $conn->error;
}
?>