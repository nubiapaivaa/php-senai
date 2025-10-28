<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = simplexml_load_file('usuarios.xml');
    foreach ($usuario->usuario as $u) {
        if ($user->email == $_POST['email'] && $u->senha == md5($_POST['senha'])) {
            $_SESSION['usuario'] = (string)$u->nome;
            header("Location: listar.php");
            exit;
        }
    }
    echo "Login invalidos.";
} else {
?>
<form method="POST">
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button type="submit">Entrar</button>
</form>
<?php } ?>
   