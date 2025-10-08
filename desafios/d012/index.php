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
    $segundo = $_GET['segundo'] ?? 0; 
    ?>

    <main>
        <h1>Calculadora de Tempo</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="segundo">Qual é o total de segundo?</label>
            <input type="number" name="segundo" id="segundo" value="<?= $segundo ?>">

            <input type="submit" value="Qual será minha idade">
        </form>
    </main>

    <main>
        <h3>Totalizando tudo</h3>
        <?php
            $minutes = floor($segundo / 60);
            $seconds = $segundo % 60;
            $hours = floor($minutes / 60);
            $minutes = $minutes % 60;
            $days = floor($hours / 24);
            $hours = $hours % 24;
            $weeks = floor($days / 7);
            $days = $days % 7;
        ?>

        <p>Analisando o valor que você digitou, <strong><?=$segundo?> segundos </strong>equivalem a um total de:</p>

        <ul style="list-style-type: disc; padding-left: 20px;">
            <li><?=$weeks?> semanas</li>
            <li><?=$days?> dias</li>
            <li><?=$hours?> horas</li>
            <li><?=$minutes?> minutos</li>
            <li><?=$seconds?> segundos</li>
        </ul>

    </main>
</body>

</html>