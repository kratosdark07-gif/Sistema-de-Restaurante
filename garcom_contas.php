<?php 
$user = $_GET['user'] ?? 'garcom'; 
$action = $_GET['action'] ?? 'abrir';
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área do Garçom - Operações</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a> 
        
        <div class="sub-nav">
            <a href="?user=<?php echo $user; ?>&action=abrir" class="<?php echo $action == 'abrir' ? 'active':''; ?>">Abrir Conta</a> | 
            <a href="?user=<?php echo $user; ?>&action=pedir" class="<?php echo $action == 'pedir' ? 'active':''; ?>">Adicionar Pedido</a> | 
            <a href="?user=<?php echo $user; ?>&action=cancelar" class="<?php echo $action == 'cancelar' ? 'active':''; ?>">Cancelar Conta</a> | 
            <a href="?user=<?php echo $user; ?>&action=fechar" class="<?php echo $action == 'fechar' ? 'active':''; ?>">Fechar Conta</a> | 
            <a href="?user=<?php echo $user; ?>&action=excluir" class="<?php echo $action == 'excluir' ? 'active':''; ?>">Excluir Pedido</a>
        </div>

        <hr>

        <?php if ($action == 'abrir') : ?>
            <h2>Realizar Abertura de Conta</h2>
            <?php
            if (isset($_POST['executar_abrir'])) {
                echo "<div class='success'><p><strong>Mesa aberta com sucesso!</strong> Dados armazenados em tempo de execução:<br> Mesa: ".$_POST['mesa']." | Garçom: ".$_POST['garcom']." | Data/Hora: ".$_POST['data_hora']."</p></div>";
            }
            ?>
            <form action="" method="POST">
                <label>Número da Mesa:</label>
                <input type="number" name="mesa" required>
                <label>Seu Nome (Garçom):</label>
                <input type="text" name="garcom" required>
                <label>Data e Hora de Abertura:</label>
                <input type="datetime-local" name="data_hora" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                <label>Primeiro Produto de Consumo:</label>
                <input type="text" name="produto_inicial" placeholder="Ex: Água Mineral">
                <button type="submit" name="executar_abrir">Salvar e Manter Conta em Aberto</button>
            </form>
        <?php endif; ?>

        <?php if ($action == 'pedir') : ?>
            <h2>Associar Produto à Conta</h2>
            <?php
            if (isset($_POST['executar_pedir'])) {
                echo "<div class='success'><p>Pedido Registrado! Quantidade: ".$_POST['qtd']."x de item associado à Mesa número ".$_POST['mesa_busca'].".</p></div>";
            }
            ?>
            <form action="" method="POST">
                <label>Buscar número da mesa em aberto:</label>
                <input type="number" name="mesa_busca" placeholder="Ex: Mesa 4" required>
                <label>Selecione o Produto:</label>
                <select name="produto_id">
                    <option value="1">Lasanha Quatro Queijos - R$ 25,00</option>
                    <option value="2">Refrigerante Lata - R$ 6,00</option>
                    <option value="3">Pudim de Leite - R$ 12,00</option>
                    <option value="4">Torta de morango - R$ 30,00</option>
                    <option value="5">Feijoada - R$ 15,00</option>
                    <option value="6">Filé ao molho madeira - R$50,00</option>
                    <option value="7">Bife ao molho - R$ 60,00</option>

                </select>
                <label>Quantidade:</label>
                <input type="number" name="qtd" value="1" min="1" required>
                <button type="submit" name="executar_pedir">Salvar Pedido</button>
            </form>
        <?php endif; ?>

        <?php if ($action == 'cancelar') : ?>
            <h2>Cancelar Conta</h2>
            <p><small>Nota: Conforme regra, contas só podem ser canceladas se NÃO tiverem pedidos associados.</small></p>
            <?php
            if (isset($_POST['executar_cancelar'])) {
                $mesa = $_POST['mesa_cancelar'];
                if ($mesa == "5") {
                    echo "<div class='error'><p>Erro: A Mesa $mesa possui pedidos! Use a opção de Fechar Conta.</p></div>";
                } else {
                    echo "<div class='success'><p>Conta da Mesa $mesa CANCELADA com sucesso e removida do mapa de abertas.</p></div>";
                }
            }
            ?>
            <form action="" method="POST">
                <label>Buscar número da mesa a cancelar:</label>
                <input type="number" name="mesa_cancelar" required>
                <button type="submit" name="executar_cancelar" class="btn-danger">Confirmar Cancelamento da Conta</button>
            </form>
        <?php endif; ?>

        <?php if ($action == 'fechar') : ?>
            <h2>Fechar Conta (Emissão de Relatório de Consumo)</h2>
            <form action="" method="POST">
                <label>Digite a Mesa para Fechamento:</label>
                <input type="number" name="mesa_fechar" required>
                <button type="submit" name="executar_fechar">Buscar e Fechar Conta</button>
            </form>
            
            <?php
            if (isset($_POST['executar_fechar'])) {
                $m = $_POST['mesa_fechar'];
                echo "<div class='report-box invoice'>";
                echo "<h3>RELATÓRIO DA CONTA - MESA $m</h3>";
                echo "<p><strong>Atendido por Garçom:</strong> Lucas Antunes<br><strong>Data/Hora Abertura:</strong> ".date('d/m/Y H:i')."</p>";
                echo "<h4>Lista de Pedidos Comercializados:</h4>";
                echo "<ul>
                        <li>1x Lasanha Quatro Queijos - R$ 45,00</li>
                        <li>2x Refrigerante Lata - R$ 12,00</li>
                      </ul>";
                echo "<h3>VALOR TOTAL DA CONTA: R$ 57,00</h3>";
                echo "<p> Para imprimir o cupom, utilize o comando do navegador: Ctrl + P (ou Cmd + P).</p>";
                echo "</div>";
            }
            ?>
        <?php endif; ?>

        <?php if ($action == 'excluir') : ?>
            <h2>Excluir Pedido da Conta</h2>
            <form action="" method="POST">
                <label>Mesa do Cliente:</label>
                <input type="number" name="mesa_excluir" value="4" required>
                <button type="submit" name="buscar_pedidos">Listar Itens Entregues</button>
            </form>

            <?php
            if (isset($_POST['buscar_pedidos']) || isset($_POST['confirmar_exclusao'])) {
                if (isset($_POST['confirmar_exclusao'])) {
                    echo "<div class='error'><p>Item Excluído! O cálculo total da conta foi reajustado.</p></div>";
                }
                echo "<h4>Selecione o pedido a ser removido (Desistência do Cliente):</h4>";
                echo "<form action='' method='POST'>
                        <p><input type='radio' name='item' value='1' checked> Item: 2x Refrigerante Lata (Valor: R$ 12,00)</p>
                        <button type='submit' name='confirmar_exclusao' class='btn-danger'>Excluir Pedido Selecionado</button>
                      </form>";
            }
            ?>
        <?php endif; ?>
    </div>
</body>
</html>