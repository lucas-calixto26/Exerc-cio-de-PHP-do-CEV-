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
    $valor1 = $_GET['valor1'] ?? 0;
    $peso1 = $_GET['peso1'] ?? 1;
    $valor2 = $_GET['valor2'] ?? 0;
    $peso2 = $_GET['peso2'] ?? 1;
    ?>

    <main>
        <h1>Médias Aritméticas</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="valor1">1º valor</label>
            <input type="number" name="valor1" id="valor1" value="<?= $valor1 ?>">
            <label for="peso1">1º peso</label>
            <input type="number" name="peso1" id="peso1" value="<?= $peso1 ?>">
            <label for="valor1">2º valor</label>
            <input type="number" name="valor2" id="valor2" value="<?= $valor2 ?>">
            <label for="peso2">2º peso</label>
            <input type="number" name="peso2" id="peso2" value="<?= $peso2 ?>">

            <input type="submit" value="Calcular médias">
        </form>
    </main>

    <main>
        <h3>calculo das médias</h3>
        <?php
        $mediaSimples = ($valor1 + $valor2) / 2;
        $mediaPonderada = ($valor1 * $peso1 + $valor2 * $peso2) / ($peso1 + $peso2);
        ?>

        <p>Analisando os valores <?=$valor1?> e <?=$valor2?>:</p>
        <ol>
            <li>A <strong>Média Aritmética Simples</strong> entre os valores é igual a <?=number_format($mediaSimples, 2, ",", ".")?></li>
            <li>A <strong>Média Aritmética Ponderada</strong> com os pesos <?=$peso1?> e <?=$peso2?> é igual a <?=number_format($mediaPonderada, 2, ",", ".")?></li>
            <ol>


    </main>
</body>

</html>