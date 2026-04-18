<?php
include("config.php");

$mensaje = "";

if ($_POST) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users
              WHERE email='$email'
              AND password='$password'";

    $result = pg_query($conn, $query);

    if (pg_num_rows($result) > 0) {
    $user = pg_fetch_assoc($result);

    session_regenerate_id(true); // 🔐 evita fixation

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre'];

    header("Location: perfil.php");
    exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - InsecureNotes</title>

<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#1d2671,#c33764);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:350px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(242, 70, 70, 0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #784d4d;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#1d2671;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#11184d;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}

.link{
    text-align:center;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="card">
    <h2> Iniciar Sesión</h2>

    <?php if($mensaje!=""){ ?>
        <div class="error"><?php echo $mensaje; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="email" placeholder="Correo">
        <input type="password" name="password" placeholder="Contraseña">
        <button type="submit">Ingresar</button>
    </form>

    <div class="link">
        <a href="registro.php">Crear cuenta</a>
    </div>
</div>

</body>
</html>