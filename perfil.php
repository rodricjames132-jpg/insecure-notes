<?php
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil - InsecureNotes</title>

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
    width:420px;
    padding:35px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(139,92,246,0.18);
    border:1px solid #ede9fe;
    text-align:center;
}

h1{
    color:#6d28d9;
    margin-bottom:10px;
}

p{
    color:#7c3aed;
    margin-bottom:25px;
    font-size:18px;
}

a{
    display:block;
    text-decoration:none;
    background:#c4b5fd;
    color:#4c1d95;
    padding:12px;
    margin:10px 0;
    border-radius:12px;
    font-weight:bold;
    transition:0.3s;
}

a:hover{
    background:#a78bfa;
    transform:scale(1.03);
}
</style>
</head>

<body>

<div class="card">
    <h1>👤 Mi Perfil</h1>

    <p>Bienvenido <?php echo $_SESSION['nombre']; ?></p>

    <a href="notas/index.php">📝 Mis Notas</a>
    <a href="logout.php">🚪 Cerrar Sesión</a>
</div>

</body>
</html>