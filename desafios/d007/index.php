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
        $salario = $_GET['salario'] ?? 0;
        $salarioMinimo = 1518;
    ?>

    <main>
        <h1>Informe seu salário</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="salario">Salário (R$)</label>
            <input type="number" name="salario" id="salario" value="<?= $salario ?>">
            <p>Considerando o salário mínimo de <strong>R$ 1.518,00</strong></p>
            <input type="submit" value="Calcular">
        </form>
    </main>

    <main>
        <h3>Resultado final</h3>
        <?php
            $quantSalarios = $salario / $salarioMinimo;
            $sobra = $salario % $salarioMinimo;
        ?>

        <p>Quem recebe um salário de <strong>R$ <?= number_format($salario, 2, ",", ".") ?></strong> ganha <strong><?= floor($quantSalarios) ?></strong> salários mínimos + <strong>R$ <?= number_format($sobra, 2, ",", ".") ?></strong></p>

    </main>
</body>

</html>