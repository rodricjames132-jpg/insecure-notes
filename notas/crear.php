<?php include("../config.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nueva Nota</title>

<style>
body{
    font-family:Arial;
    background:#f3e8ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:white;
    padding:30px;
    width:400px;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

input,textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button,a{
    background:#c4b5fd;
    color:#4c1d95;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="card">
<h2>➕ Nueva Nota</h2>

<form method="POST" action="guardar.php">
    <input name="titulo" placeholder="Título">
    <textarea name="contenido" placeholder="Contenido"></textarea>
    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php">⬅ Volver</a>
</div>

</body>
</html>