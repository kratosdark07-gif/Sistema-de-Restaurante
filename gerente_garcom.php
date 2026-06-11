<?php $user = $_GET['user'] ?? 'gerente'; 
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Garçom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a>
        <h2>Cadastrar Novo Garçom</h2>

        <?php
        if (isset($_POST['salvar'])) {

            $nome = $_POST['nome'];
            $cpf = $_POST['cpf'];
            $escolaridade = $_POST['escolaridade'];
            
            echo "<div class='success'>";
            echo "<h3>Pós-condição alcançada: Lista de garçons atualizada!</h3>";
            echo "<p><strong>Garçom Cadastrado com Sucesso:</strong></p>";
            echo "<ul>";
            echo "<li>Nome: $nome</li>";
            echo "<li>CPF: $cpf</li>";
            echo "<li>Escolaridade: $escolaridade</li>";
            echo "</ul>";
            echo "</div>";
        }
        ?>

        <form action="" method="POST">
            <label>Nome Completo:</label>
            <input type="text" name="nome" required>

            <label>Data de Nascimento:</label>
            <input type="date" name="data_nasc" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" required>

            <label>Endereço:</label>
            <input type="text" name="endereco" required>

            <label>CPF:</label>
            <input type="text" name="cpf" required>

            <label>Grau de Escolaridade:</label>
            <select name="escolaridade">
                <option value="Ensino Médio">Ensino Médio</option>
                <option value="Técnico">Ensino Técnico</option>
                <option value="Superior">Ensino Superior</option>
            </select>

            <button type="submit" name="salvar">Salvar Garçom</button>
        </form>
    </div>
</body>
</html>