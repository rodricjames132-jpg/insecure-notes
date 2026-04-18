<?php
include("config.php");

$mensaje = "";

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "INSERT INTO users(nombre,email,password)
              VALUES('$nombre','$email','$password')";

    if(pg_query($conn, $query)){
        $mensaje = "Usuario registrado correctamente";
    }else{
        $mensaje = "Error al registrar";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - InsecureNotes</title>

<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#f3e8ff,#e9d5ff,#ddd6fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:#ffffffcc;
    backdrop-filter:blur(8px);
    width:380px;
    padding:35px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(251, 249, 255, 0.18);
    border:1px solid #ede9fe;
}

h2{
    text-align:center;
    color:#6d28d9;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
}

button{
    width:100%;
    padding:12px;
    background:#c4b5fd;
    color:#4c1d95;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#a78bfa;
}

.msg{
    text-align:center;
    margin-bottom:12px;
    color:green;
}

.link{
    text-align:center;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="card">
    <h2>🧾 Crear Cuenta</h2>

    <?php if($mensaje!=""){ ?>
        <div class="msg"><?php echo $mensaje; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="email" placeholder="Correo">
        <input type="text" name="password" placeholder="Contraseña">
        <button type="submit">Registrarse</button>
    </form>

    <div class="link">
        <a href="login.php">Ya tengo cuenta</a>
    </div>
</div>

</body>
</html>