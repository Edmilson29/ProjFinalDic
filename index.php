<?php
include('config.php');

// PESQUISAR
$resultado_pesquisa = "";
if (isset($_POST['buscar'])) {
    $busca = $_POST['buscar_palavra'];
    $sql = "SELECT * FROM Palavra WHERE palavra LIKE '%$busca%'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $resultado_pesquisa .= "<ul>";
        while ($row = $res->fetch_assoc()) {
            $resultado_pesquisa .= "<li>{$row['palavra']}</li>";
        }
        $resultado_pesquisa .= "</ul>";
    } else {
        $resultado_pesquisa = "Nenhuma palavra encontrada.";
    }
}

// ADICIONAR
if (isset($_POST['adicionar'])) {
    $nova = $_POST['nova_palavra'];
    if (!empty($nova)) {
        $sql = "INSERT INTO Palavra (palavra) VALUES ('$nova')";
        $conn->query($sql);
        echo "<p style='color:green;'>Palavra adicionada com sucesso!</p>";
    }
}

// ACTUALIZAR
if (isset($_POST['actualizar'])) {
    $actual = trim($_POST['palavra_actual']);
    $nova = trim($_POST['palavra_nova']);
    if (!empty($actual) && !empty($nova)) {
        $verifica = "SELECT * FROM Palavra WHERE palavra = '$actual'";
        $resultado = $conn->query($verifica);

        if ($resultado->num_rows > 0) {
            $sql = "UPDATE Palavra SET palavra='$nova' WHERE palavra='$actual'";
            if ($conn->query($sql)) {
                echo "<p style='color:orange;'>Palavra actualizada com sucesso!</p>";
            } else {
                echo "<p style='color:red;'>Erro ao actualizar a palavra.</p>";
            }
        } else {
            echo "<p style='color:red;'>A palavra '<b>$actual</b>' não existe no dicionário.</p>";
        }
    } else {
        echo "<p style='color:red;'>Preencha todos os campos.</p>";
    }
}

// DELETAR
if (isset($_POST['deletar'])) {
    $del = $_POST['palavra_deletar'];
    if (!empty($del)) {
        $sql = "DELETE FROM Palavra WHERE palavra='$del'";
        $conn->query($sql);
        echo "<p style='color:red;'>Palavra eliminada com sucesso!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dicionário Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Dicionário Digital</h2>

    <!-- MENU -->
    <div class="menu">
        <button onclick="mostrar('pesquisar')" class="active">Pesquisar</button>
        <button onclick="mostrar('adicionar')">Adicionar</button>
        <button onclick="mostrar('actualizar')">Actualizar</button>
        <button onclick="mostrar('deletar')">Deletar</button>
    </div>

    <!-- PESQUISAR -->
    <div id="pesquisar" class="form-section active">
        <form method="post">
            <div>
                <input type="text" name="buscar_palavra" placeholder="Pesquisar" />
                <button name="buscar">Buscar</button>
            </div>
        </form>
        <?php if ($resultado_pesquisa) echo $resultado_pesquisa; ?>
    </div>

    <!-- ADICIONAR -->
    <div id="adicionar" class="form-section">
        <form method="post">
            <div>
                <input type="text" name="nova_palavra" placeholder="Palavra Nova" />
                <button name="adicionar">Adicionar</button>
            </div>
        </form>
    </div>

    <!-- ACTUALIZAR -->
    <div id="actualizar" class="form-section">
        <form method="post">
            <div>
                <input type="text" name="palavra_actual" placeholder="Palavra Actual" />
                <input type="text" name="palavra_nova" placeholder="Palavra Nova" />
                <button name="actualizar">Actualizar</button>
            </div>
        </form>
    </div>

    <!-- DELETAR -->
    <div id="deletar" class="form-section">
        <form method="post">
            <div>
                <input type="text" name="palavra_deletar" placeholder="Escreva a palavra" />
                <button name="deletar">Deletar</button>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
