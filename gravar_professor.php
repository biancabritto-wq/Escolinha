
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Professor</title>
    <link rel="stylesheet" href="http://localhost/escolinha.com.br/style.css?v=4">
</head>

<body>

<?php
require_once "conexao.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];

    if (gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha)) {

        $foto = enviar_foto(
            $_FILES["foto"],
            __DIR__ . "/uploads"
        );

        if ($foto !== false) {

            $atualizou = atualizar_foto_professor(
                $conexao,
                md5($cpf),
                $foto
            );

            if ($atualizou) {
                echo "Professor cadastrado com foto!";
            } else {
                echo "Professor cadastrado, mas houve erro ao salvar a foto.";
            }

        } else {
            echo "Professor cadastrado, mas houve erro ao enviar a foto.";
        }

    } else {
        echo "Erro ao cadastrar professor.";
    }
}
?>

<h1>Cadastro de Professor</h1>

<form method="POST" enctype="multipart/form-data">

    Nome:
    <input type="text" name="nome" required>

    CPF:
    <input type="text" name="cpf" required>

    Curso:
    <input type="text" name="curso" required>

    Login:
    <input type="text" name="login" required>

    Senha:
    <input type="password" name="senha" required>

    Foto:
    <input type="file" name="foto"
    accept="image/jpeg,image/png,image/webp" required>

    <button type="submit">Gravar professor</button>

    <br><br>

    <a href="index.php">Voltar ao início</a>

</form>

</body>
</html>
