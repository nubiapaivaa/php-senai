<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada📠</title>
</head>
<body>
    <form action="tabuada.php" method=post>
        <label>Número:</label>
        <input type = "txt" name="numero">
        <button type= "submit">Enviar</button>
</form>
</html>
<?php
$numero =$_POST["numero"];
    for($i=1; $i <=10; $i++){
        echo "$numero x $i=" . $numero*$i. "<br>"
