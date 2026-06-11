<?php $user = $_GET['user'] ?? 'gerente'; 
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Ocupação das Mesas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a>
        <h2>Relatório de Ocupação e Consumo das Mesas</h2>

        <form action="" method="POST">
            <label>Filtrar Intervalo de Datas:</label>
            <input type="date" name="d_inicio" required> à <input type="date" name="d_fim" required>
            <button type="submit" name="gerar_relatorio">Gerar Relatório de Ocupação</button>
        </form>

        <?php
        if (isset($_POST['gerar_relatorio'])) {

            $mesas_ocupadas = [
                ['mesa' => 4, 'garcom' => 'Carlos Silva', 'status' => 'Aberta', 'consumo' => 145.80],
                ['mesa' => 7, 'garcom' => 'Amanda Souza', 'status' => 'Aberta', 'consumo' => 89.00],
                ['mesa' => 12, 'garcom' => 'Carlos Silva', 'status' => 'Fechada (Pago)', 'consumo' => 320.50]
            ];

            echo "<div class='report-box'>";
            echo "<h3>Ocupação Atual e Histórica das Mesas</h3>";
            echo "<table>
                    <thead>
                        <tr>
                            <th>Número da Mesa</th>
                            <th>Garçom Atendendo</th>
                            <th>Estado da Conta</th>
                            <th>Consumo Total Gerado</th>
                        </tr>
                    </thead>
                    <tbody>";
            foreach ($mesas_ocupadas as $m) {
                echo "<tr>
                        <td>Mesa {$m['mesa']}</td>
                        <td>{$m['garcom']}</td>
                        <td>{$m['status']}</td>
                        <td>R$ ".number_format($m['consumo'], 2, ',', '.')."</td>
                      </tr>";
            }
            echo "</tbody></table>";
         echo "<br><p>Use o atalho <strong>Ctrl + P</strong> do teclado para abrir as opções de impressão do relatório.</p>";        
        }
        ?>
    </div>
</body>
</html>