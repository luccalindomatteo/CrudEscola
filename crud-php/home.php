<?php include 'proteger.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Painel</title>

  <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #eef2f7, #dbe6f6);
        margin: 0;
    }

    .navbar {
        background: linear-gradient(135deg, #8d1111, #335898);
        color: white;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .navbar strong {
        font-size: 18px;
        letter-spacing: 1px;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        background: #e74c3c;
        padding: 8px 15px;
        border-radius: 6px;
        transition: 0.3s;
        font-weight: bold;
    }

    .navbar a:hover {
        background: #c0392b;
    }

    .logo-area {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo-area img {
        width: 40px;
        height: auto;
    }

    .logo-area span {
        font-size: 18px;
        font-weight: bold;
    }

    .container {
        text-align: center;
        margin-top: 70px;
        padding: 20px;
    }

    h2 {
        color: #1e3c72;
        margin-bottom: 5px;
    }

    p {
        color: #555;
        margin-bottom: 40px;
    }

    .cards {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
    }

    .card {
        width: 250px;
        background: white;
        padding: 30px 20px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #1e3c72, #e74c3c);
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .card h3 {
        margin-bottom: 10px;
        color: #1e3c72;
    }

    .card p {
        font-size: 14px;
        color: #666;
    }

    .card a {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: bold;
    }

    .card a:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>

</head>

<body>

<div class="navbar">
    <div class="logo-area">
        <img src="logo.escola.png" alt="Logo">
        <span>Sistema Escolar</span>
    </div>
    <div>
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container">
    <h2>Bem-vindo ao sistema!
    </h2>
    <p>Escolha uma opção abaixo:</p>

    <div class="cards">

        <div class="card">
            <h3>📌 Cadastrar Aluno</h3>
            <p>Adicionar um novo aluno ao sistema</p>
            <a href="index.php">Acessar</a>
        </div>

        <div class="card">
            <h3>📋 Alunos Cadastrados</h3>
            <p>Visualizar todos os alunos</p>
            <a href="listar.php">Acessar</a>
        </div>

    </div>
</div>

</body>
</html>