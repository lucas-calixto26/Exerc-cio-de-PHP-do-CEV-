<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estrutura da Divisão</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    $dividendo = !empty($_GET['dividendo']) ? (int)$_GET['dividendo'] : 1;
    $divisor  = !empty($_GET['divisor'])  ? (int)$_GET['divisor']  : 1;


    if ($divisor == 0) {
        echo "<p>Impossível dividir por zero!</p>";
        exit();
    }

    $quociente = intdiv($dividendo, $divisor);
    $resto = $dividendo % $divisor;
    ?>

    <main>
        <h1>Anatomia de uma Divisão</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="dividendo">Dividendo</label>
            <input type="number" name="dividendo" id="dividendo" value="<?= $dividendo ?>">
            <label for="divisor">Divisor</label>
            <input type="number" name="divisor" id="divisor" value="<?= $divisor ?>">
            <input type="submit" value="Analisar">
        </form>
    </main>

    <section>
        <h2>Estrutura da divisão</h2>

        <table class="divisao">
            <tr>
                <td><?= $dividendo ?></td>
                <td><?= $divisor ?></td>
            </tr>
            <tr>
                <td><?= $resto ?></td>
                <td><?= $quociente ?></td>
            </tr>
        </table>
    </section>
</body>

</html>