<?php

use App\Config\Settings;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento</title>
</head>

<body>
    <h1>index</h1>

    <a href="<?= Settings::getUrlBase()  ?>usuarios/listar">listar Usuario</a>
    <a href="<?= Settings::getUrlBase()  ?>usuarios/ver/5">test</a>
</body>

</html>