<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>InsecureNotes</title>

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
    padding:40px;
    width:420px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(139,92,246,0.18);
    text-align:center;
    border:1px solid #ede9fe;
}

h1{
    margin-bottom:10px;
    color:#6d28d9;
    font-size:38px;
}

p{
    color:#7c3aed;
    margin-bottom:30px;
}

a{
    display:block;
    text-decoration:none;
    background:#c4b5fd;
    color:#4c1d95;
    padding:14px;
    margin:12px 0;
    border-radius:12px;
    transition:0.3s;
    font-size:18px;
    font-weight:bold;
}

a:hover{
    background:#a78bfa;
    transform:scale(1.03);
}

small{
    color:#8b5cf6;
}
</style>
</head>

<body>

<div class="card">
    <h1>📝 InsecureNotes</h1>
    <p>Sistema de notas personales vulnerable para prácticas de seguridad</p>

    <a href="registro.php">🧾 Registrarse</a>
    <a href="login.php">🔐 Iniciar Sesión</a>

    <br>
    <small>PHP Puro + PostgreSQL</small>
</div>

</body>
</html>