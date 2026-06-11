<?php $user = $_GET['user'] ?? 'gerente'; 
$painel_volta = "painel_" . $user . ".php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="<?php echo $painel_volta; ?>">⬅ Voltar ao Painel</a>
        
        <h2>Cadastrar Produto</h2>
        <?php
        if (isset($_POST['cadastrar_prod'])) {
            echo "<div class='success'>";
            echo "<p><strong>Produto adicionado com sucesso!</strong><br>";
            echo "Nome: ".$_POST['nome']." | Categoria: ".$_POST['categoria']." | Valor: R$ ".$_POST['valor']."</p>";
            echo "</div>";
        }
        ?>
        <form action="" method="POST" class="inline-form">
            <input type="text" name="nome" placeholder="Nome do Produto" required>
            <input type="text" name="porcao" placeholder="Porção/Tamanho (Ex: 500g)" required>
            <input type="number" step="0.01" name="valor" placeholder="Preço (R$)" required>
            <select name="categoria">
                <option value="Massas">Massas</option>
                <option value="Sobremesas">Sobremesas</option>
                <option value="Bebidas">Bebidas</option>
                <option value="Refeições">Refeições</option>
            </select>
            <input type="number" name="estoque" placeholder="Qtd Estoque" required>
            <button type="submit" name="cadastrar_prod">Salvar Produto</button>
        </form>

        <hr>

        <h2>Buscar, Alterar ou Excluir Produtos</h2>
        <form action="" method="GET">
            <input type="hidden" name="user" value="<?php echo $user; ?>">
            <label>Buscar por Nome ou Categoria:</label>
            <input type="text" name="busca" placeholder="Ex: Lasanha ou Bebidas">
            <button type="submit">Buscar</button>
        </form>

        <?php

        $produtos = [
            ['id' => 1, 'nome' => 'Lasanha Quatro Queijos', 'porcao' => 'Individual', 'valor' => 45.00, 'categoria' => 'Massas', 'estoque' => 15],
            ['id' => 2, 'nome' => 'Refrigerante Lata', 'porcao' => '350ml', 'valor' => 6.00, 'categoria' => 'Bebidas', 'estoque' => 120],
            ['id' => 3, 'nome' => 'Pudim de Leite', 'porcao' => 'Fatia', 'valor' => 12.00, 'categoria' => 'Sobremesas', 'estoque' => 8],
            ['id' => 4, 'nome' => 'Bife ao molho', 'porcao' => '2 pessoas', 'valor' => 60.00, 'categoria' => 'Refeições', 'estoque' => 20],
            ['id' => 5, 'nome' => 'Torta de morango', 'porcao' => 'Fatia', 'valor' => 30.00, 'categoria' => 'Sobremesa', 'estoque' => 25],
            ['id' => 6, 'nome' => 'Feijoada', 'porcao' => '2 pessoas', 'valor' => 15,00, 'categoria' => 'Refeições', 'estoque' => 67],
            ['id' => 7, 'nome' => 'Filé ao molho madeira', 'porcao' => '1 pessoa', 'valor' => 50,00, 'categoria' => 'Refeições', 'estoque' => 20]
            ];  

        if (isset($_POST['acao_excluir'])) {
            echo "<div class='error'><p>Produto ID ".$_POST['prod_id']." excluído com sucesso (Lista de visualização atualizada)!</p></div>";
        }
        if (isset($_POST['acao_salvar_alterar'])) {
            echo "<div class='success'><p>Produto ID ".$_POST['prod_id']." alterado para: ".$_POST['novo_nome']." | Novo Valor: R$ ".$_POST['novo_valor']."</p></div>";
        }

        $busca = $_GET['busca'] ?? '';
        echo "<table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Porção</th>
                        <th>Preço Unitário</th>
                        <th>Categoria</th>
                        <th>Qtd Estoque</th>
                        <th>Ações (UC004)</th>
                    </tr>
                </thead>
                <tbody>";
        foreach ($produtos as $p) {
            if ($busca == '' || stripos($p['nome'], $busca) !== false || stripos($p['categoria'], $busca) !== false) {
                echo "<tr>
                        <td>{$p['nome']}</td>
                        <td>{$p['porcao']}</td>
                        <td>R$ ".number_format($p['valor'], 2, ',', '.')."</td>
                        <td>{$p['categoria']}</td>
                        <td>{$p['estoque']}</td>
                        <td>
                            <form action='' method='POST' style='display:inline;'>
                                <input type='hidden' name='prod_id' value='{$p['id']}'>
                                <input type='text' name='novo_nome' value='{$p['nome']}' style='width:100px;'>
                                <input type='number' step='0.01' name='novo_valor' value='{$p['valor']}' style='width:60px;'>
                                <button type='submit' name='acao_salvar_alterar' class='btn-mini'>Alterar</button>
                                <button type='submit' name='acao_excluir' class='btn-mini btn-danger'>Excluir</button>
                            </form>
                        </td>
                      </tr>";
            }
        }
        echo "</tbody></table>";
        ?>
    </div>
</body>
</html>