<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="estilo.css">
    <script src="arquivo.js"></script>
    <title>Resultado da pesquisa</title>
</head>
<body>

<?php
include "conectar.php";

// ========== EXCLUIR ==========
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir_email'])) {
    $emailParaExcluir = $_POST['excluir_email'];
    $sqlDelete = mysqli_query($conexao, "DELETE FROM usuario WHERE email = '$emailParaExcluir'");
    if ($sqlDelete) {
        echo "<script>alert('Usuário excluído com sucesso!'); window.location.href = window.location.href;</script>";
		echo"<script language='javascript' type='text/javascript'>
         window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Erro ao excluir usuário.');</script>";
    }
}

// ========== ALTERAR ==========
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['atualizar'])) {
    $emailOriginal = $_POST['email_original'];
    $novoNome = $_POST['novo_nome'];
    $novoLogin = $_POST['novo_login'];
    $novoEmail = $_POST['novo_email'];

    $sqlUpdate = mysqli_query($conexao, "UPDATE usuario SET nome='$novoNome', login='$novoLogin', email='$novoEmail' WHERE email='$emailOriginal'");
    if ($sqlUpdate) {
        echo "<script>alert('Usuário atualizado com sucesso!'); window.location.href = window.location.href;</script>";
		echo"<script language='javascript' type='text/javascript'>
         window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Erro ao atualizar usuário.');</script>";
    }
}

// ========== FORMULÁRIO DE EDIÇÃO ==========
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['editar_email'])) {
    $emailParaEditar = $_POST['editar_email'];
    $sqlBusca = mysqli_query($conexao, "SELECT * FROM usuario WHERE email = '$emailParaEditar'");
    if ($linha = mysqli_fetch_array($sqlBusca)) {
        ?>
        <h2>Alterar Usuário</h2>
        <form method="POST">
            <input type="hidden" name="email_original" value="<?= htmlspecialchars($linha['email']) ?>">
            <p><strong>Nome:</strong> <input type="text" name="novo_nome" value="<?= htmlspecialchars($linha['nome']) ?>"></p>
            <p><strong>Login:</strong> <input type="text" name="novo_login" value="<?= htmlspecialchars($linha['login']) ?>"></p>
            <p><strong>Email:</strong> <input type="email" name="novo_email" value="<?= htmlspecialchars($linha['email']) ?>"></p>
            <input type="submit" name="atualizar" value="Salvar Alterações">
        </form>
        <hr>
        <?php
    }
}

// ========== PESQUISA ==========
if (isset($_POST['email'])) {
    $email = $_POST["email"];
    $sql = mysqli_query($conexao, "SELECT * FROM usuario WHERE email LIKE '%" . $email . "%'");
    $row = mysqli_num_rows($sql);

    if ($row > 0) {
        while ($linha = mysqli_fetch_array($sql)) {
            echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";

            echo "<p><strong>Nome:</strong> " . htmlspecialchars($linha['nome']) . "</p>";
            echo "<p><strong>Login:</strong> " . htmlspecialchars($linha['login']) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($linha['email']) . "</p>";

            // Formulário de exclusão
            echo "<form method='POST' style='display:inline-block; margin-right:10px;' onsubmit=\"return confirm('Deseja realmente excluir este usuário?');\">";
            echo "<input type='hidden' name='excluir_email' value='" . htmlspecialchars($linha['email']) . "'>";
            echo "<input type='submit' value='Excluir'>";
            echo "</form>"
			
            // Formulário de edição
            echo "<form method='POST' style='display:inline-block;'>";
            echo "<input type='hidden' name='editar_email' value='" . htmlspecialchars($linha['email']) . "'>";
            echo "<input type='submit' value='Alterar'>";
            echo "</form>";

            echo "</div>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!'); window.history.go(-1);</script>";
    }
}

mysqli_close($conexao);
?>

</body>
</html>