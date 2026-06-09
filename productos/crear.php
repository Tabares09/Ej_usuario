<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
        }

        .container{
            width:400px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,0.1);
            padding:35px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.4);
            color:white;
        }

        .title{
            text-align:center;
            margin-bottom:30px;
            font-size:30px;
            color:#38bdf8;
        }

        .input-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-size:15px;
            color:#cbd5e1;
        }

        input{
            width:100%;
            padding:14px;
            border:none;
            outline:none;
            border-radius:12px;
            background:#f1f5f9;
            font-size:15px;
            transition:0.3s;
        }

        input:focus{
            transform:scale(1.02);
            box-shadow:0 0 10px #38bdf8;
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:12px;
            background:#38bdf8;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
        }

        button:hover{
            background:#0ea5e9;
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(56,189,248,.4);
        }

    </style>

</head>
<body>

    <div class="container">

        <h1 class="title">Crear Producto</h1>

        <form action="ProcesoCrear.php" method="POST">

            <div class="input-group">
                <label for="nombre">Nombre del producto</label>

                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    placeholder="Ej: Laptop Gamer"
                    required
                >
            </div>

            <div class="input-group">
                <label for="precio">Precio</label>

                <input 
                    type="number" 
                    id="precio" 
                    name="precio"
                    placeholder="Ej: 1200"
                    required
                >
            </div>

            <div class="input-group">
                <label for="stock">Stock</label>

                <input 
                    type="number" 
                    id="stock" 
                    name="stock"
                    placeholder="Ej: 15"
                    required
                >
            </div>

            <button type="submit">
                Guardar Producto
            </button>

        </form>

    </div>

</body>
</html>