<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Detalle del Auto</h2>
    <?php if ($usuario): ?>
        <ul>
            <li><strong>ID:</strong> <?= htmlspecialchars($usuario->getId()) ?></li>
            <li><strong>Nombre:</strong> <?= htmlspecialchars($usuario->getNombre()) ?></li>
            <li><strong>Email:</strong> <?= htmlspecialchars($usuario->getEmail()) ?></li>
            <li><strong>Rol:</strong> <?= htmlspecialchars($usuario->getRol()) ?></li>

        </ul>   
        <?php endif ?>
</body

    </html>