<?php
include("../DB/conexion.php");

if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID de producto no válido.");
}

$id = $_POST['id'];

$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    die("Producto no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>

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
            padding:20px;
        }

        .container{
            width:450px;
            background:rgba(255,255,255,0.07);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:25px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,.5);
            color:white;
        }

        .title{
            text-align:center;
            font-size:32px;
            margin-bottom:30px;
            color:#d4af37;
            font-weight:bold;
        }

        .input-group{
            margin-bottom:22px;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#e5e7eb;
            font-size:15px;
        }

        input{
            width:100%;
            padding:14px;
            border:none;
            outline:none;
            border-radius:12px;
            background:#f8fafc;
            font-size:15px;
            transition:0.3s;
        }

        input:focus{
            transform:scale(1.02);
            box-shadow:0 0 12px rgba(212,175,55,.6);
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg,#d4af37,#b8860b);
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            transform:translateY(-3px);
            box-shadow:0 12px 25px rgba(212,175,55,.4);
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#9ca3af;
            text-decoration:none;
            font-size:14px;
        }

        .back:hover{
            color:#d4af37;
        }

    </style>

</head>
<body>

    <div class="container">

        <h1 class="title">✏️ Editar Producto</h1>

        <form action="procesar_actualizacion.php" method="POST">

            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="input-group">
                <label>Nombre</label>
                <input type="text" name="nombre"
                       value="<?= htmlspecialchars($producto['nombre']) ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Precio</label>
                <input type="number" name="precio"
                       value="<?= htmlspecialchars($producto['precio']) ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Stock</label>
                <input type="number" name="stock"
                       value="<?= htmlspecialchars($producto['stock']) ?>"
                       required>
            </div>

            <button type="submit">
                Actualizar Producto
            </button>

        </form>

        <a href="lista.php" class="back">← Volver a la lista</a>

    </div>

</body>
</html>