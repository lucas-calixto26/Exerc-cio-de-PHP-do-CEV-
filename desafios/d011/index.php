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
    $porcentagem = $_GET['porcentagem'] ?? 0;
    ?>

    <main>
        <h1>Reajustador de Preços</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="valor">Preço do Produto (R$)</label>
            <input type="number" name="valor" id="valor" value="<?= $valor ?>">
            <label for="porcentagem">Qual será o porcentual de reajuste? (<span id="valorPorcentagem"><?= $porcentagem ?></span>%) </label>
            <input type="range" name="porcentagem" id="porcentagem" min="0" max="100" step="1" value="<?= $porcentagem ?>" oninput="document.getElementById('valorPorcentagem').innerText = this.value">

            <input type="submit" value="Calcular reajuste">
        </form>
    </main>

    <main>
        <h3>Resultado do reajuste</h3>
        <?php
        $novoValor = $valor + ($valor * $porcentagem / 100);
        ?>

        <p>O produto que custava R$<?= $valor ?>, com <strong><?= $porcentagem ?> de aumento</strong> vai passar a custar <strong>R$<?= number_format($novoValor, 2, ',', '.') ?></strong> a partir de agora.</p>

    </main>
</body>

</html>