<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estrutura da Divisão</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .divisao {
            display: inline-block;
            font-size: 24px;
            text-align: center;
            margin-top: 10px;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .linha {
            border-left: 2px solid black;
            border-bottom: 2px solid black;
            display: inline-block;
            padding: 0px 15px;
            vertical-align: top;
        }

        .lado {
            display: inline-block;
            vertical-align: top;
            padding: 10px;
        }

        h2 {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    $valor = $_GET['valor'] ?? 0; 
    ?>

    <main>
        <h1>Caixa Eletrônico</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="valor">Qual valor você deseja sacar? (R$)*</label>
            <input type="number" name="valor" id="valor" value="<?= $valor ?>">
            <h5>*Notas disponíveis: R$100, R$50, R$10 e R$5</h5>

            <input type="submit" value="Sacar">
        </form>
    </main>

    <main>
        <h3>Saque de R$0,00 realizado</h3>
        <?php
            $quant100 = intdiv($valor, 100);
            $valor = $valor % 100;
            $quant50 = intdiv($valor, 50);
            $valor = $valor % 50;
            $quant10 = intdiv($valor, 10);
            $valor = $valor % 10;
            $quant5 = intdiv($valor, 5);
            $valor = $valor % 5;

            if ($valor != 0) {
                echo "<p>Não é possível sacar o valor solicitado com as notas disponíveis.</p>";
                echo "<p>Valor restante que não pode ser sacado: R$" . number_format($valor, 2, ',', '.') . "</p>";
                exit;
            }
        ?>

        <p>O caixa eletrônico vai te entregar as seguintes notas:</p>

        <ul style="list-style-type: disc; padding-left: 20px;">
            <li>100 x <?=$quant100?></li>
            <li>50 x <?=$quant50?></li>
            <li>10 x <?=$quant10?></li>
            <li>5 x <?=$quant5?></li>
        </ul>

    </main>
</body>

</html>