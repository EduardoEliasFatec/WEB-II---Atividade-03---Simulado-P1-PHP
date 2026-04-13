<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['txtnome'];
    $email = $_POST['txtemail'];

    if (isset($nome) && isset($email)) {
        $_SESSION['nome'] = $nome;
        setcookie("email", $email, time() + 60 * 60);
        header('Location:quiz.php');
    }

}

?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Quiz</title>
</head>

<body>
    <div class="container">
        <form action="#" method="post">
            <label>Nome:</label><br>
            <input type="text" name="txtnome" placeholder="Insira seu nome" required><br><br>
            <label>Email:</label><br>
            <input type="email" name="txtemail" placeholder="Insira seu nome" required><br><br>
            <input type="submit">
        </form>
    </div>
</body>

</html>
