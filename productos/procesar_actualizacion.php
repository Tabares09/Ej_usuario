<?php
include("../DB/conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];

$sql = "UPDATE productos 
        SET nombre = ?, precio = ?, stock = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$ok = $stmt->execute([$nombre, $precio, $stock, $id]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización de Producto</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f0f0f,#1e1e1e,#2c2c2c);
        }

        .card{
            width:430px;
            padding:40px;
            border-radius:25px;
            background:rgba(255,255,255,0.07);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.1);
            text-align:center;
            color:white;
            box-shadow:0 20px 50px rgba(0,0,0,.5);
        }

        .icon{
            font-size:60px;
            margin-bottom:15px;
        }

        h1{
            font-size:28px;
            margin-bottom:15px;
            color:#d4af37;
        }

        p{
            color:#d1d5db;
            margin-bottom:25px;
            font-size:15px;
        }

        .btn{
            display:inline-block;
            padding:14px 24px;
            border-radius:14px;
            text-decoration:none;
            font-weight:bold;
            color:white;
            background:linear-gradient(135deg,#d4af37,#b8860b);
            transition:0.3s;
        }

        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(212,175,55,.4);
        }

        .success{
            color:#22c55e;
        }

        .error{
            color:#ef4444;
        }

    </style>

</head>
<body>

    <div class="card">

        <?php if ($ok): ?>

            <div class="icon">🛍️</div>
            <h1 class="success">Producto actualizado</h1>
            <p>Los datos del producto se actualizaron correctamente en el sistema.</p>

        <?php else: ?>

            <div class="icon">❌</div>
            <h1 class="error">Error al actualizar</h1>
            <p>No se pudo actualizar el producto. Intenta nuevamente.</p>

        <?php endif; ?>

        <a class="btn" href="lista.php">
            Volver a productos
        </a>

    </div>

</body>
</html>
