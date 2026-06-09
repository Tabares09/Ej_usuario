<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal</title>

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
            background:
            linear-gradient(135deg,#0f0f0f,#1e1e1e,#2c2c2c);
            overflow:hidden;
        }

        /* EFECTOS DE FONDO */

        .circle{
            position:absolute;
            border-radius:50%;
            filter:blur(80px);
            opacity:0.4;
        }

        .circle1{
            width:300px;
            height:300px;
            background:#d4af37;
            top:-100px;
            left:-100px;
        }

        .circle2{
            width:250px;
            height:250px;
            background:#ffffff;
            bottom:-100px;
            right:-100px;
        }

        /* CONTENEDOR */

        .container{
            position:relative;
            width:850px;
            padding:50px;
            border-radius:30px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.1);
            box-shadow:0 20px 50px rgba(0,0,0,.5);
            text-align:center;
            color:white;
        }

        .logo{
            font-size:55px;
            margin-bottom:10px;
        }

        h1{
            font-size:45px;
            margin-bottom:15px;
            color:#d4af37;
        }

        p{
            color:#d1d5db;
            font-size:18px;
            margin-bottom:45px;
        }

        /* CARDS */

        .cards{
            display:flex;
            justify-content:center;
            gap:30px;
            flex-wrap:wrap;
        }

        .card{
            width:280px;
            padding:35px;
            border-radius:25px;
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.1);
            transition:0.4s;
            box-shadow:0 10px 25px rgba(0,0,0,.3);
        }

        .card:hover{
            transform:translateY(-10px) scale(1.03);
            border-color:#d4af37;
            box-shadow:0 20px 35px rgba(212,175,55,.3);
        }

        .icon{
            font-size:60px;
            margin-bottom:20px;
        }

        .card h2{
            margin-bottom:15px;
            color:#fff;
        }

        .card p{
            font-size:15px;
            margin-bottom:25px;
            color:#d1d5db;
        }

        .btn{
            display:inline-block;
            text-decoration:none;
            padding:14px 28px;
            border-radius:14px;
            background:linear-gradient(135deg,#d4af37,#b8860b);
            color:white;
            font-weight:bold;
            transition:0.3s;
        }

        .btn:hover{
            transform:scale(1.05);
            box-shadow:0 10px 20px rgba(212,175,55,.4);
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .container{
                width:90%;
                padding:35px;
            }

            h1{
                font-size:35px;
            }

            .cards{
                flex-direction:column;
                align-items:center;
            }

        }

    </style>

</head>
<body>

    <!-- EFECTOS -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <!-- CONTENIDO -->
    <div class="container">

        <div class="logo">👑</div>

        <h1>Panel Principal</h1>

        <p>
            Administra usuarios y productos con un diseño moderno y elegante.
        </p>

        <div class="cards">

            <!-- USUARIOS -->
            <div class="card">

                <div class="icon">👤</div>

                <h2>Usuarios</h2>

                <p>
                    Gestiona usuarios, registros y administración del sistema.
                </p>

                <a href="usuarios/lista.php" class="btn">
                    Entrar
                </a>

            </div>

            <!-- PRODUCTOS -->
            <div class="card">

                <div class="icon">🛍️</div>

                <h2>Productos</h2>

                <p>
                    Administra inventario, precios y productos disponibles.
                </p>

                <a href="productos/lista.php" class="btn">
                    Entrar
                </a>

            </div>

        </div>

    </div>

</body>
</html>