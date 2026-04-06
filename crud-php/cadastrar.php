<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (email, senha) VALUES ('$email', '$senha')";

    if ($conn->query($sql) === TRUE) {
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Cadastrar</button>
</form>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Aluno</title>

    <style>
        body {
            font-family: Arial;
            background: #eef1f5;
            margin: 0;
        }

        .navbar {
            background: #2f3640;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .msg {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
        }

        .sucesso {
            background: #d4edda;
            color: #155724;
        }

        .erro {
            background: #f8d7da;
            color: #721c24;
        }

        label {
            margin-top: 10px;
            display: block;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #2f3640;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #353b48;
        }

        .links {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div>📚 Sistema Escolar</div>
    <div>
        <a href="listar.php">Alunos</a> |
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container">
    <h2>Cadastrar Aluno</h2>

    <?php if ($mensagem == "sucesso") { ?>
        <div class="msg sucesso">✅ Aluno cadastrado com sucesso!</div>
    <?php } elseif ($mensagem == "erro") { ?>
        <div class="msg erro">❌ Erro ao cadastrar!</div>
    <?php } ?>

    <form method="POST">

        <label>Nome do aluno</label>
        <input type="text" name="nome" placeholder="Ex: João Silva" required>

        <label>Idade</label>
        <input type="number" name="idade" placeholder="Ex: 18" required>

        <label>RA (Registro do aluno)</label>
        <input type="text" name="ra" placeholder="Ex: 202400123" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Ex: joao@gmail.com" required>
        
        <label>CPF</label>
        <input type="text" name="cpf" placeholder="Ex: 99988877765" required>

        <button type="submit">Cadastrar</button>
    </form>

    <div class="links">
        <a href="listar.php">Ver alunos cadastrados</a>
    </div>
</div>

</body>
</html>