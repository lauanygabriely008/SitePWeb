<?php
include "conectar.php"; // conecta ao banco

// Recebe os dados do formulário
$nome  = $_POST["nome"];
$email = $_POST["email"];
$login = $_POST["login"];
$senha = md5($_POST["senha"]); // criptografa a senha

// Insere no banco
$sql = "INSERT INTO usuario (nome, email, login, senha) 
        VALUES ('$nome', '$email', '$login', '$senha')";

if (mysqli_query($conexao, $sql)) {
    echo "<script>
            alert('Usuário cadastrado com sucesso!');
            window.location.href = 'Adocao.html';
          </script>";
} else {
    echo "<script>
            alert('Erro ao cadastrar usuário: " . mysqli_error($conexao) . "');
            window.history.back();
          </script>";
}

mysqli_close($conexao);
?>
