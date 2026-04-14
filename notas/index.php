<?php
include("../config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM notas WHERE user_id = $user_id";
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Notas</title>

<style>
body{
    font-family:Arial, Helvetica, sans-serif;
    background:#f3e8ff;
    padding:30px;
}

h1{
    color:#6d28d9;
}

.top{
    margin-bottom:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:15px;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

h3{
    color:#4c1d95;
}

p{
    color:#444;
}

a,button{
    background:#c4b5fd;
    color:#4c1d95;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    cursor:pointer;
    margin-right:8px;
    font-weight:bold;
}

a:hover,button:hover{
    background:#a78bfa;
}
</style>
</head>

<body>

<h1>📝 Mis Notas</h1>

<div class="top">
    <a href="crear.php">➕ Nueva Nota</a>
    <a href="../perfil.php">⬅ Volver</a>
</div>

<hr>

<?php while($nota = pg_fetch_assoc($result)) { ?>

<div class="card">

    <h3><?php echo $nota['titulo']; ?></h3>

    <p><?php echo $nota['contenido']; ?></p>

    <a href="editar.php?id=<?php echo $nota['id']; ?>">✏️ Editar</a>

    <form method="POST" action="eliminar.php" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
        <button type="submit">🗑 Eliminar</button>
    </form>

</div>

<?php } ?>

</body>
</html>