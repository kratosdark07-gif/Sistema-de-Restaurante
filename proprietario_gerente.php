<?php $user = $_GET['user'] ?? 'proprietario'; 
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Gerente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a>
        <h2>Cadastrar Novo Gerente do Estabelecimento</h2>

        <?php
        if (isset($_POST['salvar_gerente'])) {
            echo "<div class='success'>";
            echo "<h3>Pós-condição: Tabela de gerentes atualizada!</h3>";
            echo "<p>Gerente <strong>".$_POST['nome']."</strong> cadastrado com o login <code>".$_POST['login_gerente']."</code>.</p>";
            echo "</div>";
        }
        ?>

        <form action="" method="POST">
            <div class="row">
                <input type="text" name="nome" placeholder="Nome Completo" required>
                <input type="text" name="endereco" placeholder="Endereço Completo" required>
            </div>
            <div class="row">
                <input type="text" name="telefone" placeholder="Telefone" required>
                <input type="email" name="email" placeholder="E-mail profissional" required>
            </div>
            <div class="row">
                <input type="text" name="rg" placeholder="RG" required>
                <input type="text" name="cpf" placeholder="CPF" required>
            </div>
            <div class="row">
                <input type="text" name="login_gerente" placeholder="Definir Username/Login" required>
                <input type="password" name="senha" placeholder="Definir Senha" required>
            </div>
            <button type="submit" name="salvar_gerente">Salvar e Registrar Gerente</button>
        </form>
    </div>
</body>
</html>