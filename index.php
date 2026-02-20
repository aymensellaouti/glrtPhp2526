<?php declare(strict_types=1) ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RT GL</title>
    <style>
        td {
            border: solid 2px blue
        }
    </style>
</head>

<body>
    <?php include 'exemples.php'?>
    <h1>Hello World RT GL</h1>
    <div>
        <?php 
            somme(1,2,3,4,5);
            echo "La somme de {$x} et {$y} est égale à {$som}"; ?>

        <table>
            <?php foreach ($notes as $note) { ?>
                <tr>
                    <td><?= $note ?></td>
                </tr>
            <?php } ?>
        </table>
        <table>
            <?php foreach ($cartes as $carteName => $carte) { ?>
                <tr>
                    <td><?= $carteName ?></td>
                    <td><?= $carte ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>