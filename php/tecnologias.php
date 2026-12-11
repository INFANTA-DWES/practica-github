<?php
$tecnologias = ["HTML", "PHP", "Java"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tecnologías</title>
</head>
<body>
<h1>Tecnologías</h1>
<ul>
    <?php foreach ($tecnologias as $tecnologia): ?>
        <li><?php echo htmlspecialchars($tecnologia); ?></li>
    <?php endforeach; ?>
</ul>
</body>
</html>