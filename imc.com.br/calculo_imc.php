<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado do IMC</title>
</head>
<body>
    <h2>Resultado do Cálculo</h2>

    <?php
    // Pegando as informações do formulário (via POST)
    $nome   = $_POST['nome'];
    $idade  = $_POST['idade'];
    $altura = $_POST['altura'];
    $peso   = $_POST['peso'];

    // Cálculo do IMC
    $imc = $peso / ($altura * $altura);

    // Exibindo resultado
    echo "<p>$nome você está com $idade anos e seu IMC é: <strong>" . number_format($imc, 2, ',', '.') . "</strong></p>";
    ?>
</body>
</html>