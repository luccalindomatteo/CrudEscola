<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

include 'proteger.php';
include 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $ra = $_POST['ra'] ?? '';
    $email = $_POST['email'] ?? '';
    $cpf = $_POST['cpf'] ?? '';

    if (!empty($nome) && !empty($idade) && !empty($ra)) {
        $stmt = $conn->prepare("INSERT INTO alunos (nome, idade, ra, email, cpf) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sisss", $nome, $idade, $ra, $email, $cpf);
            if ($stmt->execute()) $mensagem = "sucesso"; else $mensagem = "erro";
            $stmt->close();
        } else {
            die("Erro no prepare: " . $conn->error);
        }
    } else $mensagem = "erro";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastrar Aluno - Colégio Futurama</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #e74c3c);
    display: flex;
    justify-content: center;
    align-items: center;
}

.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    display: flex;
    justify-content: space-between;
    padding: 15px 60px; /* mais espaço lateral */
    font-weight: 500;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    z-index: 10;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
    font-weight: 500;
    transition: 0.3s;
}

.navbar a:hover { text-decoration: underline; }

.wrapper {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 80px; /* espaço para a navbar */
    padding-bottom: 40px;
    box-sizing: border-box;
}

.container {
    background: #ffffff;
    padding: 30px 25px;
    width: 320px;
    max-width: 90%;
    border-radius: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
    display: flex;
    flex-direction: column;
    /* overflow removido para não rolar internamente */
}

h2 {
    color: #1e3c72;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 22px;
}

.msg {
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-weight: 500;
    font-size: 14px;
}

.sucesso { background: #d4edda; color: #155724; }
.erro { background: #f8d7da; color: #721c24; }

form { display: flex; flex-direction: column; gap: 12px; }

label { font-weight: 500; text-align: left; font-size: 14px; }

input {
    width: 100%;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #1e3c72;
    box-shadow: 0 0 8px rgba(30,60,114,0.3);
}

button {
    padding: 12px;
    background: linear-gradient(135deg, #1e3c72, #e74c3c);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.links { margin-top: 15px; }
.links a { color: #1e3c72; text-decoration: none; font-weight: 500; transition: 0.3s; }
.links a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="navbar">
    <div>Colégio Futurama</div>
    <div>
        <a href="listar.php">Alunos</a> |
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="wrapper">
    <div class="container">
        <h2>Cadastrar Aluno</h2>

        <?php if ($mensagem == "sucesso") { ?>
            <div class="msg sucesso">✅ Aluno cadastrado com sucesso!</div>
        <?php } elseif ($mensagem == "erro") { ?>
            <div class="msg erro">❌ Erro ao cadastrar!</div>
        <?php } ?>

        <form method="POST">
            <label>Nome</label>
            <input type="text" name="nome" required>
            <label>Idade</label>
            <input type="number" name="idade" required>
            <label>RA</label>
            <input type="text" name="ra" required>
            <label>Email</label>
            <input type="email" name="email" required>
            <label>CPF</label>
            <input type="text" name="cpf" required>
            <button type="submit">Cadastrar</button>
        </form>

        <div class="links">
            <a href="listar.php">Ver alunos</a>
        </div>
    </div>
</div>

</body>
</html>