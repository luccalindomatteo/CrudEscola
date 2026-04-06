<?php
include 'proteger.php';
include 'conexao.php';

$id = $_GET['id'];
$sql = "SELECT * FROM alunos WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Aluno - Colégio Futurama</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    width: 100%;
    height: 100%;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #1f38a9, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
}

.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    background: linear-gradient(135deg, #1e3c72, #e74c3c);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    font-weight: 500;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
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
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 100vh;
    padding-top: 120px; /* espaço para navbar */
    padding-bottom: 40px;
}

.container {
    background: #ffffff;
    padding: 30px 25px;
    width: 360px;
    max-width: 90%;
    border-radius: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    text-align: center;
    display: flex;
    flex-direction: column;
    animation: fadeIn 0.5s ease;
}

h2 {
    color: #1e3c72;
    margin-bottom: 25px;
    font-weight: 700;
    font-size: 24px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

label {
    text-align: left;
    font-weight: 500;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #2a3c8f;
    box-shadow: 0 0 8px rgba(102,126,234,0.3);
}

button {
    padding: 12px;
    background: linear-gradient(135deg, #273bae, #cc2e2e);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.links {
    margin-top: 18px;
    text-align: center;
}

.links a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.links a:hover {
    text-decoration: underline;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="navbar">
    <div> Colégio Futurama</div>
    <div>
        <a href="listar.php">Voltar</a>
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="wrapper">
    <div class="container">
        <h2>Editar Aluno</h2>

        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label>Nome</label>
            <input type="text" name="nome" value="<?php echo $row['nome']; ?>" required>

            <label>Idade</label>
            <input type="number" name="idade" value="<?php echo $row['idade']; ?>" required>

            <label>RA</label>
            <input type="text" name="ra" value="<?php echo $row['ra']; ?>" required>

            <label>CPF</label>
            <input type="text" name="cpf" value="<?php echo $row['cpf']; ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

            <button type="submit">Atualizar</button>
        </form>

        <div class="links">
            <a href="listar.php">← Voltar para lista</a>
        </div>
    </div>
</div>

</body>
</html>