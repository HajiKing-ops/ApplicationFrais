<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php?page=connexion" method="POST">
        <?php if(isset($error)): ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>
        <label>Login</label><br></br>
        <input type="text" name="login" required><br></br>
         <label>password</label><br></br>
        <input type="password" name ="password" required><br></br>
        <button type="Submit" id="submit">submit</button>
            <?php 
            echo password_hash("caribou", PASSWORD_DEFAULT);
            ?>
    </form>
    
</body>
</html>

insert into visiteur (nom, prenom, adresse, ville, code_postal, dateEmbauche, login, mdp) values as ('caribou', 'caribou', 'stras', 'renne', '23000', '2026-02-01', 'caribou', '$2y$10$I8KW4MxR.d1RM3AaNZkxWOVZDhthWm0wStUtwyf2hKhorpU42C5FC')
