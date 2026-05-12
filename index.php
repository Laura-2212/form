<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <form method="post">
        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome" placeholder="Digite o seu nome" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Digite o seu email" required>

        <label for="senha">Senha</label>
        <input type="password" name="senha" id="senha" placeholder="Digite a sua senha">

        <label>Se descreva em <strong>uma</strong> palavra</label>
        <input type="text" name="msg" id="msg" required>

        <input type="submit" value="Enviar Dados">
    </form>
    <?php 
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $msg = $_POST["msg"];

        echo "<div class='resultado'>";
        echo "<strong>Resumo do envio:</strong><br>";
        echo "Seu nome: $nome <br>";
        echo "Seu email: $email <br>";
        echo "Eu sou: $msg <br>";
        echo "</div>";
    ?>
</div>
</body>
</html>