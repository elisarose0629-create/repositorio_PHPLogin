<?php
session_start();

// Corrección de la ruta del PDF para entorno local
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'database.php';

$message = '';

if(!empty($_POST['email']) && !empty($_POST['password'])) {
    
    // 1. VERIFICAR SI EL USUARIO YA EXISTE EN LA BASE DE DATOS
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $check_email->bindParam(':email', $_POST['email']);
    $check_email->execute();
    
    if ($check_email->rowCount() > 0) {
        // Mensaje requerido por la actividad propuesta
        $message = 'El usuario ya existe en la base de datos. Por favor, intente crear el usuario con otras credenciales.';
    } else {
        // 2. SI NO EXISTE, SE PROCEDE A REGISTRARLO
        $sql = "INSERT INTO users (email, password) VALUES (:email, :password)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":email", $_POST['email']);
        $stmt->bindValue(":password", password_hash($_POST['password'], PASSWORD_BCRYPT));

        if($stmt->execute()):
            $message = 'Nuevo usuario creado con éxito';
        else:
            $message = 'Disculpe, debe de haber ocurrido un problema al crear la cuenta';
        endif;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Regístrese a continuación</title>
    <!-- Corrección de la ruta para el CSS -->
    <link rel="stylesheet" type="text/css" href="./assets/css/style.css">
    <link href="http://fonts.googleapis.com/css?family=Comfortaa" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="header">
    <a href="index.php">App: NetFaceBloc</a>
</div>

    <?php if(!empty($message)): ?>
        <p><?= $message ?></p>
    <?php endif;?>

    <h1>Registro</h1>
    <span>o <a href="login.php">Iniciar sesión</a></span>

    <form action="register.php" method="POST">
        <input type="text" placeholder="Ingrese su email" name="email" required>
        <input type="password" placeholder="Ingrese password" name="password" required>
        <input type="password" placeholder="Confirme password" name="confirm_password" required>
        <input type="submit" value="Registrarse">
    </form>
</body>
</html>