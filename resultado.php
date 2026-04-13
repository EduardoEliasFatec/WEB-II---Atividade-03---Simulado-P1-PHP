<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header('Location:index.php');
}

$url = "https://phrase-api.vercel.app/api/list/random";
$resposta = file_get_contents($url);
$dados = json_decode($resposta, true);

function corrigir($respostas)
{

    $gabarito = [

        "r1" => "alt2",
        "r2" => "alt2",
        "r3" => "alt2",
        "r4" => "alt2", // GET
        "r5" => ["alt2", "alt3"],
        "r6" => "alt3",
        "r7" => "alt2",
        "r8" => "alt2",
        "r9" => "alt2",
        "r10" => "alt3",
        "r11" => "alt3",
        "r12" => "alt2",
        "r13" => "alt2",
        "r14" => "alt2",
        "r15" => "alt2",
        "r16" => "alt2",
        "r17" => ["alt1", "alt2"],
        "r18" => "alt2",
        "r19" => "alt2",
        "r20" => "alt2"
    ];

    $acertos = 0;

    foreach ($gabarito as $questao => $correta) {

        if (!isset($respostas[$questao]))
            continue;

        if (is_array($correta)) {

            $usuario = $respostas[$questao];

            sort($usuario);
            sort($correta);

            if ($usuario == $correta) {
                $acertos++;
            }

        } else {

            if ($respostas[$questao] == $correta) {
                $acertos++;
            }
        }
    }

    return $acertos;
}


$acertos = corrigir($_POST);

$nome = $_SESSION['nome'];
$email = $_COOKIE['email'] ?? "Não informado";

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>

<body>
    <div class="container resultado">

        <h2>Resultado do Quiz</h2>

        <?php
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Acertos:</strong> $acertos</p>";

        if ($acertos <= 10) {
            echo "<p><strong>Desempenho:</strong> Precisa revisar</p>";
        } elseif ($acertos <= 17) {
            echo "<p><strong>Desempenho:</strong> Quase lá</p>";
        } else {
            echo "<p><strong>Desempenho:</strong> Excelente</p>";
        }
        echo "<br><br><strong>Frase motivacional:</strong><br>";
        echo $dados['text'];
        ?>

        <br><br>
        <a id="sair" href="logout.php">Sair</a>
    </div>
</body>

</html>