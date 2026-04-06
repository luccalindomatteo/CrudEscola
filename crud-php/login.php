<?php
session_start();
include 'conexao.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $_SESSION['usuario'] = $email;
        header("Location: home.php");
        exit();
    } else {
        $erro = "Email ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login - Colégio Futurama</title>

<style>
html, body {
    margin: 0;
    padding: 0;
    height: 100%;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1e3c72, #e74c3c);
    min-height: 100vh;

    display: flex;
    flex-direction: column;
}

/* ÁREA PRINCIPAL */
.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD LOGIN */
.box {
    background: #ffffff;
    padding: 40px 35px;
    width: 350px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
}

/* LOGO */
.logo {
    width: 100px;
    margin-bottom: 15px;
}

/* TITULO */
h2 {
    margin-bottom: 20px;
    color: #1e3c72;
}

/* INPUTS */
input {
    width: 100%;
    padding: 12px;
    margin-top: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}

/* BOTÃO */
button {
    width: 100%;
    margin-top: 18px;
    padding: 12px;
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

/* ERRO */
.erro {
    background: #fdecea;
    color: #c0392b;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* FOOTER */
.footer {
    width: 100%; /* ocupa toda a LARGURA  da tela */
    background: #1e3c72;
    color: white;
    text-align: center;
    padding: 15px;  
    font-size: 14px; /* tamanho da letra */
}

/* ... */

html, body {
    margin: 0;   /* tira o espaço branco em volta */
    padding: 0;  /* tira espaço interno */
    height: 100%;  /* ocupa a tela interira */
    overflow: hidden;  /* REMOVE a rolagem da página*/
 
}

</style>

</head>

<body>

<div class="main">
    <div class="box">

        <img src="logo.escola.png" class="logo">

        <h2>Colégio Futurama</h2>

        <?php if ($erro != "") { ?>
            <div class="erro"><?php echo $erro; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>

    </div>
</div>

<div class="footer">
    © 2026 Colégio Futurama 🚀
</div>

</body>
</html>