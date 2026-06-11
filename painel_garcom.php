<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Garçom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Área Operacional - Garçom </h1>
            <p><a href="index.php">Sair do Sistema</a></p>
        </header>

        <div class="menu-grid">
            <div class="card garcom">
                <h3>Controle de Mesas e Pedidos</h3>
                <p>Gerencie o fluxo de atendimento do salão:</p>
                <a href="garcom_contas.php?user=garcom&action=abrir" class="btn">Abrir Conta da Mesa</a>
                <a href="garcom_contas.php?user=garcom&action=pedir" class="btn">Adicionar Itens/Pedido</a>
                <a href="garcom_contas.php?user=garcom&action=cancelar" class="btn">Cancelar Conta Vazia</a>
                <a href="garcom_contas.php?user=garcom&action=fechar" class="btn">Fechar Conta (Emitir Consumo)</a>
                <a href="garcom_contas.php?user=garcom&action=excluir" class="btn">Excluir Pedido (Desistência)</a>
            </div>
        </div>
    </div>
</body>
</html>