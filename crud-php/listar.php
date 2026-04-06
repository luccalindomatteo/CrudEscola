<?php 
include 'proteger.php';
include 'conexao.php'; 

$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

$sql = "SELECT * FROM alunos";

if (!empty($busca)) {
    $sql .= " WHERE nome LIKE '%$busca%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Alunos</title>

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

        .container {
            width: 85%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2f3640;
            color: white;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
        }

        .edit { background: #27ae60; }
        .delete { background: #e74c3c; }

        input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #2f3640;
            color: white;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div>📚 Sistema Escolar</div>
    <div>
        <a href="index.php" style="color:white;">Cadastrar</a> |
        <a href="logout.php" style="color:white;">Sair</a>
    </div>
</div>

<div class="container">
    <h2>Lista de Alunos</h2>

    <!-- 🔍 BUSCA -->
    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="busca" placeholder="Buscar aluno..." 
               value="<?php echo $busca; ?>">
        <button type="submit">Buscar</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Idade</th>
            <th>RA</th>
            <th>CPF</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>

        <?php
        $nomesContados = [];

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {

                $nome = $row['nome'];

                if (!isset($nomesContados[$nome])) {
                    $nomesContados[$nome] = 0;
                }

                $nomesContados[$nome]++;

                if ($nomesContados[$nome] > 1) {
                    $letra = chr(64 + $nomesContados[$nome]);
                    $nomeExibido = $nome . " " . $letra;
                } else {
                    $nomeExibido = $nome;
                }

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$nomeExibido}</td>
                        <td>{$row['idade']}</td>
                        <td>{$row['ra']}</td>
                        <td>{$row['cpf']}</td>
                        <td>{$row['email']}</td>
                        <td>
                            <a class='btn edit' href='editar.php?id={$row['id']}'>Editar</a>
                            <a class='btn delete' href='deletar.php?id={$row['id']}'>Excluir</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Nenhum aluno encontrado</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>