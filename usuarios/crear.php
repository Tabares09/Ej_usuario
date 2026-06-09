<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>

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
            background:linear-gradient(135deg,#fff8e7,#f5d98b,#d4af37);
        }

        .container{
            width:420px;
            padding:40px;
            border-radius:25px;
            background:rgba(255,255,255,0.9);
            backdrop-filter:blur(10px);
            box-shadow:0 15px 40px rgba(0,0,0,.25);
            border:2px solid #d4af37;
        }

        .title{
            text-align:center;
            margin-bottom:35px;
            font-size:34px;
            color:#b8860b;
            font-weight:bold;
            letter-spacing:1px;
        }

        .input-group{
            margin-bottom:25px;
        }

        label{
            display:block;
            margin-bottom:10px;
            color:#8b7500;
            font-size:16px;
            font-weight:600;
        }

        input{
            width:100%;
            padding:15px;
            border:2px solid #e6c35c;
            border-radius:14px;
            outline:none;
            background:#fffdf7;
            font-size:15px;
            transition:0.3s;
        }

        input:focus{
            border-color:#d4af37;
            box-shadow:0 0 15px rgba(212,175,55,.5);
            transform:scale(1.02);
        }

        button{
            width:100%;
            padding:16px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg,#d4af37,#b8860b);
            color:white;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
            letter-spacing:1px;
        }

        button:hover{
            transform:translateY(-4px);
            box-shadow:0 12px 25px rgba(184,134,11,.4);
        }

        .container::before{
            content:"";
            position:absolute;
            width:120px;
            height:120px;
            background:rgba(212,175,55,.15);
            border-radius:50%;
            top:-40px;
            right:-40px;
        }

    </style>

</head>
<body>

    <div class="container">

        <h1 class="title">Crear Usuario</h1>

        <form action="ProcesoCrear.php" method="POST">

            <div class="input-group">
                <label for="nombre">Nombre</label>

                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre"
                    placeholder="Ingresa el nombre"
                    required
                >
            </div>

            <div class="input-group">
                <label for="email">Email</label>

                <input 
                    type="email" 
                    id="email" 
                    name="email"
                    placeholder="correo@gmail.com"
                    required
                >
            </div>

            <button type="submit">
                Crear Usuario
            </button>

        </form>

    </div>

</body>
</html>