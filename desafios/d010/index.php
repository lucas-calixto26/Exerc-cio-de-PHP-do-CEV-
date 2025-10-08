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
    $anoNascimento = $_GET['anoNascimento'] ?? 2000;
    $ano = $_GET['ano'] ?? date('Y');
    ?>

    <main>
        <h1>Calculando a sua idade</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="anoNascimento">Em que ano você nasceu?</label>
            <input type="number" name="anoNascimento" id="anoNascimento" max="<?= date('Y') - 1 ?>" value="<?= $anoNascimento ?>">
            <label for="ano">Quer saber sua idade em que ano? (atualmente estamos em <?= date('Y') ?>)</label>
            <input type="number" name="ano" id="ano" value="<?= $ano ?>">

            <input type="submit" value="Qual será minha idade">
        </form>
    </main>

    <main>
        <h3>Resultado</h3>
        <?php
            if ($ano < $anoNascimento) {
                echo "<p>Você ainda não nasceu!</p>";
                return;
            }
            if ($ano > date('Y')) {
                echo "<p>Você está falando do futuro?</p>";
                return;
            }
            $idade = $ano - $anoNascimento;
        ?>

        <p>Quem nasceu em <?=$anoNascimento?> vai ter <strong><?=$idade?> anos   </strong> em <?=$ano?>.</p>

    </main>
</body>

</html>