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
           $num = $_GET['number'];
           echo "O número escolhido foi <strong>$num</strong>.<br>";
           echo "O seu antecessor é " . ($num - 1) . ".<br>";
           echo "O seu sucessor é " . ($num + 1) . ".";
        ?>
        
        <button><a href="javascript:history.go(-1)">Voltar para a página anterior</a></button>
    </main>

</body>

</html>