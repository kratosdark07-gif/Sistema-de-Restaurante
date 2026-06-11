<?php $user = $_GET['user'] ?? 'gerente'; 
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calcular Comissões</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a>
        <h2>Calcular Comissões dos Garçons</h2>

        <form action="" method="POST">
            <label>Escolha o Mês Base:</label>
            <input type="month" name="mes_base" required>
            
            <label>Ou escolha um intervalo de datas específico:</label>
            <input type="date" name="data_inicio"> até <input type="date" name="data_fim">

            <button type="submit" name="calcular">Calcular e Gerar Relatório</button>
        </form>

        <?php
        if (isset($_POST['calcular'])) {
            $mes = $_POST['mes_base'];
 
            $dados_vendas = [
                ['nome' => 'Carlos Silva', 'total_vendido' => 5400.00],
                ['nome' => 'Amanda Souza', 'total_vendido' => 7250.00],
                ['nome' => 'Pedro Rocha', 'total_vendido' => 3100.00]
            ];

            echo "<div class='report-box' id='printable-report'>";
            echo "<h3>Relatório Histórico de Comissões - Período: $mes</h3>";
            echo "<table>
                    <thead>
                        <tr>
                            <th>Nome Completo do Garçom</th>
                            <th>Total Vendido no Período</th>
                            <th>Comissão Devida (10%)</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            foreach ($dados_vendas as $v) {
                $comissao = $v['total_vendido'] * 0.10;
                echo "<tr>
                        <td>{$v['nome']}</td>
                        <td>R$ ".number_format($v['total_vendido'], 2, ',', '.')."</td>
                        <td><strong>R$ ".number_format($comissao, 2, ',', '.')."</strong></td>
                      </tr>";
            }
            echo "</tbody></table>";
           echo "<br><p> Para imprimir o relatório, pressione <strong>Ctrl + P.</p>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>