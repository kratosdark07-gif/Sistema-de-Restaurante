<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Proprietário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Diretoria - Proprietário </h1>
            <p>Acesso Total e Irrestrito Garantido</p>
            <p><a href="index.php">Sair do Sistema</a></p>
        </header>

        <div class="menu-grid">
            <div class="card proprietario">
                <h3>Recrutamento de Gestão</h3>
                <a href="proprietario_gerente.php?user=proprietario" class="btn" >Cadastrar Gerente</a>
            </div>

            <div class="card gerente">
                <h3>Supervisão Gerencial</h3>
                <a href="gerente_garcom.php?user=proprietario" class="btn">Cadastrar Garçom</a>
                <a href="gerente_produtos.php?user=proprietario" class="btn">Modificar Cardápio</a>
                <a href="gerente_comissoes.php?user=proprietario" class="btn">Auditar Comissões</a>
                <a href="gerente_relatorios.php?user=proprietario" class="btn">Auditar Faturamento/Mesas</a>
            </div>

            <div class="card garcom">
                <h3>Supervisão de Salão</h3>
                <a href="garcom_contas.php?user=proprietario&action=abrir" class="btn">Telas do Garçom</a>
            </div>
        </div>
    </div>
</body>
</html>