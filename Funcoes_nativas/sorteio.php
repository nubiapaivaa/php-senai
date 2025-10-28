<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');


if (!isset($_SESSION['sorteios'])) {
    $_SESSION['sorteios'] = [];
}

$premio = '';
$rifa = '';
$dataHora = '';
$erro = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $premio = trim($_POST['premio']);
    $inicio = (int)$_POST['inicio'];
    $fim = (int)$_POST['fim'];

    if ($inicio >= $fim) {
        $erro = "O número inicial deve ser menor que o final.";
    } else {

        $todos = range($inicio, $fim);
        $jaSorteados = array_column($_SESSION['sorteios'], 'numero');
        $disponiveis = array_diff($todos, $jaSorteados);

        if (empty($disponiveis)) {
            $erro = "Todos os números desse intervalo já foram sorteados.";
        } else {
            $rifa = $disponiveis[array_rand($disponiveis)];
            $dataHora = date('d/m/Y H:i');

            $_SESSION['sorteios'][] = [
                'premio' => $premio,
                'numero' => $rifa,
                'data' => $dataHora,
                'intervalo' => "$inicio a $fim"
            ];
        }
    }
}
if (isset($_GET['reset'])) {
    $_SESSION['sorteios'] = [];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sorteio</title>
    <link rel="stylesheet" href="estilosorteio.css">
</head>
<body>
    <h1>Sorteio de Prêmio</h1>

    <form method="post">
        <input type="text" name="premio" placeholder="Digite o prêmio" required>
        <input type="number" name="inicio" placeholder="De" required>
        <input type="number" name="fim" placeholder="Até" required>
        <button type="submit">Sortear</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= $erro ?></p>
    <?php elseif ($rifa): ?>
        <p><b>Prêmio:</b> <?= htmlspecialchars($premio) ?></p>
        <p><b>Número sorteado:</b> <?= $rifa ?></p>
        <p><b>Data:</b> <?= $dataHora ?></p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sorteios'])): ?>
        <h2>Lista de prêmios sorteados</h2>
        <ul>
            <?php foreach ($_SESSION['sorteios'] as $s): ?>
                <li>
                    <b><?= htmlspecialchars($s['premio']) ?></b> — Nº <?= $s['numero'] ?> 
                    (Intervalo: <?= $s['intervalo'] ?>) — <?= $s['data'] ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="?reset=1" style="color:rgb(255, 0, 136);">Limpar lista</a></p>
    <?php endif; ?>
</body>
</html>
