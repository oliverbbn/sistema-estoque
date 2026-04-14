<?php
$produtos = ["Placa Mãe", "Processador i7","Memória RAM 16GB", "SSD 1TB", "Fonte 600W"];
$precos = [850,1900.50,320,450,380];
$quantidades = [15,0,32,8,20];


$subtotal0=$precos[0]*$quantidades[0];
$subtotal1=$precos[1]*$quantidades[1];
$subtotal2=$precos[2]*$quantidades[2];
$subtotal3=$precos[3]*$quantidades[3];
$subtotal4=$precos[4]*$quantidades[4];

$patrimonioTotal = $subtotal0+$subtotal1+$subtotal2+$subtotal3+$subtotal4


?>
<DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Estoque PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    td {
        text-align: center;
    }
    
    </style>

</head>
<body class="bg-dark text-white p-5">
    <div class="container text-center" style="max-whidth: 500px;">
        <h1 class="text-warning mb-4">Sistema de Estoque PHP</h1>
<div class="container mt-5">
    <h2>Painel de Estoque Geral</h2>
    <?php
        if ($quantidades[0] == 0 ||$quantidades[1] == 0 || $quantidades[2] == 0 || $quantidades[3] == 0 || $quantidades[4] == 0 )
    {
    echo "<div class='p-3 mb-2 bg-danger text-white'> Atenção: Existem produtos esgotados 
precisando de reposição imediata junto aos fornecedores!</div>";
    }
    ?>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Preço Unitário</th>
                <th>Qtdde em Estoque</th>
                <th>Subtotal (R$)</th>
                <th>Status</th>
            <tr>
</thead>
<tbody>
    <tr>
        <td>0</td>
        <td><?php echo $produtos[0];?></td>
        <td>R$ <?php echo number_format($precos[0],2,',','.'); ?></td>
        <td><?php echo $quantidades[0]; ?> un.</td>
        <td>R$ <?php echo number_format($subtotal0,2,',','.'); ?></td>
        <td>
            <?php
            if ($quantidades[0]>0){
                echo "<span style='color green;font-weight:bold;'>Disponível</span>";
            } else {
                echo "<span style='color: red;font-weight:bold;'>Esgotado</span>";
            }
            ?>
        </td>
    </tr>
    <tr>
        <td>1</td>
        <td><?php echo $produtos[1];?></td>
        <td>R$ <?php echo number_format($precos[1],2,',','.'); ?></td>
        <td><?php echo $quantidades[1]; ?> un.</td>
        <td>R$ <?php echo number_format($subtotal1,2,',','.'); ?></td>
        <td>
            <?php
            if ($quantidades[1]>0){
                echo "<span style='color green;font-weight:bold;'>Disponível</span>";
            } else {
                echo "<span style='color: red;font-weight:bold;'>Esgotado</span>";
            }
            ?>
        </td>
    </tr>
    <tr>
        <td>2</td>
        <td><?php echo $produtos[2];?></td>
        <td>R$ <?php echo number_format($precos[2],2,',','.'); ?></td>
        <td><?php echo $quantidades[2]; ?> un.</td>
        <td>R$ <?php echo number_format($subtotal2,2,',','.'); ?></td>
        <td>
            <?php
            if ($quantidades[2]>0){
                echo "<span style='color green;font-weight:bold;'>Disponível</span>";
            } else {
                echo "<span style='color: red;font-weight:bold;'>Esgotado</span>";
            }
            ?>
        </td>
    </tr>
    <tr>
        <td>3</td>
        <td><?php echo $produtos[3];?></td>
        <td>R$ <?php echo number_format($precos[3],2,',','.'); ?></td>
        <td><?php echo $quantidades[3]; ?> un.</td>
        <td>R$ <?php echo number_format($subtotal3,2,',','.'); ?></td>
        <td>
            <?php
            if ($quantidades[3]>0){
                echo "<span style='color green;font-weight:bold;'>Disponível</span>";
            } else {
                echo "<span style='color: red;font-weight:bold;'>Esgotado</span>";
            }
            ?>
        </td>
    </tr>
    <tr>
        <td>4</td>
        <td><?php echo $produtos[4];?></td>
        <td>R$ <?php echo number_format($precos[4],2,',','.'); ?></td>
        <td><?php echo $quantidades[4]; ?> un.</td>
        <td>R$ <?php echo number_format($subtotal4,2,',','.'); ?></td>
        <td>
            <?php
            if ($quantidades[4]>0){
                echo "<span style='color green;font-weight:bold;'>Disponível</span>";
            } else {
                echo "<span style='color: red;font-weight:bold;'>Esgotado</span>";
            }
            ?>
        </td>
    </tr>
    
</tbody>
<tfoot>
    <tr>
        <td colspan="6">
            <h2 font-weight:bold class="text-info mb-4">Patrimônio Total em Estoque: R$ <?php
        echo number_format($patrimonioTotal,2,',','.')?></h2>
                

    </tr>
</table>
</div>




