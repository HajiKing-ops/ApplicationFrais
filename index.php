<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="Controllers/controleurConnexion.php" method="POST">
        <?php if(isset($error)): ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>
        <label>Login</label><br></br>
        <input type="text" name="login" required><br></br>
         <label>password</label><br></br>
        <input type="password" name ="password" required><br></br>
        <button type="Submit" id="submit">submit</button>

    </form>
    
</body>
</html>