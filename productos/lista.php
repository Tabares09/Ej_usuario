<?php
include("../DB/conexion.php");

$sql = "SELECT * FROM productos";
$result = $pdo->query($sql);
$productos = $result->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            min-height:100vh;
            background:linear-gradient(135deg,#0f0f0f,#1e1e1e,#2c2c2c);
            padding:40px;
            color:white;
        }

        .container{
            max-width:1200px;
            margin:auto;
            background:rgba(255,255,255,0.06);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:25px;
            padding:35px;
            box-shadow:0 20px 40px rgba(0,0,0,.4);
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
            flex-wrap:wrap;
            gap:20px;
        }

        h1{
            font-size:38px;
            color:#d4af37;
        }

        .btn-crear{
            text-decoration:none;
            background:linear-gradient(135deg,#d4af37,#b8860b);
            color:white;
            padding:14px 24px;
            border-radius:14px;
            font-weight:bold;
            transition:0.3s;
            box-shadow:0 8px 20px rgba(212,175,55,.3);
        }

        .btn-crear:hover{
            transform:translateY(-3px);
            box-shadow:0 12px 25px rgba(212,175,55,.5);
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:20px;
        }

        thead{
            background:#d4af37;
            color:white;
        }

        th{
            padding:18px;
            text-align:left;
            font-size:16px;
        }

        td{
            padding:18px;
            border-bottom:1px solid rgba(255,255,255,0.08);
            color:#f1f5f9;
        }

        tbody tr{
            transition:0.3s;
        }

        tbody tr:hover{
            background:rgba(255,255,255,0.05);
        }

        .acciones{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn{
            border:none;
            padding:10px 16px;
            border-radius:10px;
            color:white;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .editar{
            background:#2563eb;
        }

        .editar:hover{
            background:#1d4ed8;
            transform:scale(1.05);
        }

        .eliminar{
            background:#dc2626;
        }

        .eliminar:hover{
            background:#b91c1c;
            transform:scale(1.05);
        }

        @media(max-width:768px){

            .header{
                flex-direction:column;
                align-items:flex-start;
            }

            table{
                display:block;
                overflow-x:auto;
            }

        }

    </style>

</head>
<body>

    <div class="container">

        <div class="header">

            <h1>🛍️ Lista de Productos</h1>

            <a href="crear.php" class="btn-crear">
                + Crear Producto
            </a>

        </div>

        <table>

            <thead>

                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach($productos as $p): ?>

                    <tr>

                        <td><?= $p['nombre'] ?></td>

                        <td>$<?= $p['precio'] ?></td>

                        <td><?= $p['stock'] ?></td>

                        <td>

                            <div class="acciones">

                                <form action="Actualizar.php" method="POST">

                                    <input 
                                        type="hidden" 
                                        name="id" 
                                        value="<?= $p['id'] ?>"
                                    >

                                    <button 
                                        type="submit" 
                                        class="btn editar"
                                    >
                                        Editar
                                    </button>

                                </form>

                                <form action="Eliminar.php" method="POST">

                                    <input 
                                        type="hidden" 
                                        name="id" 
                                        value="<?= $p['id'] ?>"
                                    >

                                    <button 
                                        type="submit" 
                                        class="btn eliminar"
                                    >
                                        Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>
</html>