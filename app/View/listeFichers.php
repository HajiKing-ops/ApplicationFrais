<?php
require_login();
require_role(ROLE_COMPTABLE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des fiches</title>
</head>
<body>
    <h1>Liste des fiches de frais</h1>
    <p>Bonjour <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
    <p>La page comptable est la prochaine étape du projet.</p>
</body>
</html>
