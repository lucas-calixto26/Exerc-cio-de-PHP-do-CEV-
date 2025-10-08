<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main>
        <h1>Resultado do final</h1>

        <?php
            $numero = $_GET['number'];
            if (strpos($numero, ",") !== false) {
                $numero = str_replace(",", ".", $numero);
            }
            $int = (int) $numero;
            $real = $numero - $int;

            echo "Analisando o número " . number_format($numero, 3, ',', '.') . " informado pelo usuário: <br>";
            echo "<ul>";
            echo "<li>Parte inteira: " . number_format($int, 0, ',', '.') . "</li>";
            echo "<li>Parte decimal: " . number_format($real, 3, ',', '.') . "</li>";
            echo "</ul>";
        ?>


        <button><a href="javascript:history.go(-1)">Voltar para a página anterior</a></button>
    </main>

</body>

</html>