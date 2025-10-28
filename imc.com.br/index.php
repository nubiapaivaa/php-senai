<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cálculo do IMC⚖️</title>
</head>
<body>

    <img src="imc rosa.jpg" alt="" srcset="" width="650px" height="400px">
    <h2>Formulário para Cálculo do IMC</h2>
    <form action="calculo_imc.php" method="post">
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label>Idade:</label>
        <input type="number" name="idade" required><br><br>

        <label>Altura (em metros, ex: 1.75):</label>
        <input type="text" name="altura" required><br><br>

        <label>Peso (em kg):</label>
        <input type="text" name="peso" required><br><br>

        <button type="submit">Calcular IMC</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>