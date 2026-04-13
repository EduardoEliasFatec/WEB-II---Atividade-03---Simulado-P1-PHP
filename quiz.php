<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header('Location:index.php');
}

$perguntas = [

    1 => [
        "texto" => "O comando echo é utilizado para:",
        "tipo" => "radio",
        "alternativas" => [
            "Receber dados",
            "Exibir dados",
            "Criar funções",
            "Encerrar o código"
        ]
    ],

    2 => [
        "texto" => "Em PHP, uma variável começa com:",
        "tipo" => "radio",
        "alternativas" => ["#", "$", "@", "&"]
    ],

    3 => [
        "texto" => "Qual é uma variável válida?",
        "tipo" => "radio",
        "alternativas" => ["\$1nome", "\$nome_usuario", "nome$", "\$nome-usuario"]
    ],

    4 => [
        "texto" => "Qual método envia dados pela URL?",
        "tipo" => "select",
        "alternativas" => ["POST", "GET"]
    ],

    5 => [
        "texto" => "Sobre o método POST (marque as corretas):",
        "tipo" => "checkbox",
        "alternativas" => [
            "Dados ficam visíveis na URL",
            "Mais seguro para envio de dados",
            "Permite envio de grande volume de dados",
            "Só funciona com textos"
        ]
    ],

    6 => [
        "texto" => "Qual input é mais adequado para senha?",
        "tipo" => "radio",
        "alternativas" => ["text", "email", "password"]
    ],

    7 => [
        "texto" => "Qual permite escolher apenas UMA opção?",
        "tipo" => "radio",
        "alternativas" => ["checkbox", "radio", "text", "textarea"]
    ],

    8 => [
        "texto" => "Checkbox é usado quando:",
        "tipo" => "select",
        "alternativas" => ["Apenas uma opção", "Múltiplas opções"]
    ],

    9 => [
        "texto" => "A tag select serve para:",
        "tipo" => "radio",
        "alternativas" => ["Campo de texto", "Lista suspensa", "Botão", "Sessão"]
    ],

    10 => [
        "texto" => "Qual estrutura usamos para decisão?",
        "tipo" => "radio",
        "alternativas" => ["for", "echo", "if", "array"]
    ],

    11 => [
        "texto" => "Qual estrutura usamos para repetição?",
        "tipo" => "radio",
        "alternativas" => ["if", "echo", "for", "isset"]
    ],

    12 => [
        "texto" => "Um array é:",
        "tipo" => "radio",
        "alternativas" => [
            "Uma função",
            "Uma variável com múltiplos valores",
            "Um formulário",
            "Um loop"
        ]
    ],

    13 => [
        "texto" => "Para criar uma função usamos:",
        "tipo" => "radio",
        "alternativas" => ["create", "function", "def", "func"]
    ],

    14 => [
        "texto" => "Sessões servem para:",
        "tipo" => "radio",
        "alternativas" => [
            "Armazenar no navegador",
            "Armazenar no servidor",
            "Criar HTML",
            "Fazer requisições"
        ]
    ],

    15 => [
        "texto" => "Cookies são armazenados:",
        "tipo" => "select",
        "alternativas" => ["No servidor", "No navegador"]
    ],

    16 => [
        "texto" => "Qual função pode consumir API?",
        "tipo" => "radio",
        "alternativas" => ["echo", "file_get_contents", "isset", "print_r"]
    ],

    17 => [
        "texto" => "Sobre cURL (marque as corretas):",
        "tipo" => "checkbox",
        "alternativas" => [
            "Faz requisições HTTP",
            "Consome APIs",
            "Apenas imprime dados",
            "Substitui sessão"
        ]
    ],

    18 => [
        "texto" => "Para acessar dados via POST usamos:",
        "tipo" => "radio",
        "alternativas" => ["\$_GET", "\$_POST", "\$_SESSION", "\$_COOKIE"]
    ],

    19 => [
        "texto" => "Para verificar se variável existe:",
        "tipo" => "radio",
        "alternativas" => ["check()", "isset()", "exist()", "verify()"]
    ],

    20 => [
        "texto" => "Para iniciar uma sessão usamos:",
        "tipo" => "radio",
        "alternativas" => [
            "start_session()",
            "session_start()",
            "init_session()",
            "begin_session()"
        ]
    ]
];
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
        <form action="resultado.php" method="post">
            <ol>

                <?php
                foreach ($perguntas as $num => $p) {

                    echo "<li>";
                    echo "<label>{$p['texto']}</label>";
                    echo "<ul>";

                    if ($p['tipo'] == "select") {

                        echo "<select name='r$num' required>";

                        foreach ($p['alternativas'] as $i => $alt) {
                            echo "<option value='alt" . ($i + 1) . "'>$alt</option>";
                        }

                        echo "</select>";
                    } elseif ($p['tipo'] == "checkbox") {

                        foreach ($p['alternativas'] as $i => $alt) {
                            $id = "r{$num}_alt" . ($i + 1);

                            echo "<input type='checkbox' name='r{$num}[]' id='$id' value='alt" . ($i + 1) . "'>";
                            echo "<label for='$id'> $alt</label><br>";
                        }
                    } else {

                        foreach ($p['alternativas'] as $i => $alt) {
                            $id = "r{$num}_alt" . ($i + 1);

                            echo "<input type='radio' name='r$num' id='$id' value='alt" . ($i + 1) . "' required>";
                            echo "<label for='$id'> $alt</label><br>";
                        }
                    }

                    echo "</ul>";
                    echo "</li><br>";
                }
                ?>

                <br><input type="submit">
            </ol>
        </form>
    </div>

</body>

</html>