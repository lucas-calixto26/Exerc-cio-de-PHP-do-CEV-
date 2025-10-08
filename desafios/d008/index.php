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
    $number = $_GET['number'] ?? 0;
    ?>

    <main>
        <h1>Informe um número</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="number">Número</label>
            <input type="number" name="number" id="number" value="<?= $number ?>">
            <input type="submit" value="Calcular Raízes">
        </form>
    </main>

    <main>
        <h3>Resultado final</h3>
        <?php
            $raizQuadrada = sqrt($number);
            $raizCubica = $number ** (1/3);
        ?>

        <p>Analisando o <strong>número <?= $number?></strong>, temos:</p>
        <ol>
            <li>A sua raiz quadrada é <strong><?=$raizQuadrada?></strong></li>
            <li>A sua raiz cúbica é <strong><?=$raizCubica?></strong></li>
        <ol>

    </main>
</body>

</html>