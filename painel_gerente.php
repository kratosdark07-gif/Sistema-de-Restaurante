<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Gerente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Painel Administrativo - Gerente </h1>
            <p><a href="index.php">Sair do Sistema</a></p>
        </header>

        <div class="menu-grid">
            <div class="card gerente">
                <h3>Gestão do Estabelecimento</h3>
                <p>Controle operacional de recursos e relatórios:</p>
                <a href="gerente_garcom.php?user=gerente" class="btn">Cadastrar Garçom</a>
                <a href="gerente_produtos.php?user=gerente" class="btn">Gestão do Cardápio (Produtos)</a>
                <a href="gerente_comissoes.php?user=gerente" class="btn">Calcular Comissões (10%)</a>
                <a href="gerente_relatorios.php?user=gerente" class="btn">Relatório de Ocupação de Mesas</a>
            </div>
        </div>
    </div>
</body>
</html>