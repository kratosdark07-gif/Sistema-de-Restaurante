<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Restaurante - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">
        <h2>Acesso ao Sistema de Restaurante</h2>
        
        <?php
        if (isset($_POST['login'])) {
            $usuario = $_POST['usuario'];
            $senha = $_POST['senha'];

            if (($usuario == 'gerente' && $senha == '123') ||
                ($usuario == 'garcom' && $senha == '123') ||
                ($usuario == 'proprietario' && $senha == 'admin')) {

                if ($usuario == 'garcom') {
                    header("Location: painel_garcom.php");
                } elseif ($usuario == 'gerente') {
                    header("Location: painel_gerente.php");
                } elseif ($usuario == 'proprietario') {
                    header("Location: painel_proprietario.php");
                }
                exit();
            } else {
                echo "<p class='error'>Usuário, senha ou perfil incorretos!</p>";
            }
        }
        ?>

        <form action="index.php" method="POST">
        
            <label>Usuário:</label>
            <input type="text" name="usuario" placeholder="Ex: garcom, gerente ou proprietario  " required>

            <label>Senha:</label>
            <input type="password" name="senha" placeholder="Senha" required>

            <button type="submit" name="login">Entrar</button>
        </form>
    </div>
</body>
</html>