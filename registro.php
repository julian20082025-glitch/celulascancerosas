<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $institucion = $_POST['institucion'];
    $clave = $_POST['clave'];

    $archivo = "datosusuario.txt";

    $datos =
    "Nombre: ".$nombre."\n".
    "Correo: ".$correo."\n".
    "Institucion: ".$institucion."\n".
    "Clave: ".$clave."\n".
    "-----------------------------\n";

    file_put_contents($archivo,$datos,FILE_APPEND);

    header("Location: plataforma.php");

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro | CellVision AI</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{

            min-height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            overflow:hidden;

            background:#f7f9ff;

            position:relative;

        }

        /* FONDO */

        body::before{

            content:"";

            position:absolute;

            width:100%;
            height:100%;

            background:
            radial-gradient(circle at top left,#ffd8ef,transparent 30%),
            radial-gradient(circle at bottom right,#cde6ff,transparent 30%),
            radial-gradient(circle at center,#e5dbff,transparent 30%);

            animation:fondo 10s infinite alternate;

            z-index:-2;

        }

        @keyframes fondo{

            0%{
                transform:scale(1);
            }

            100%{
                transform:scale(1.1);
            }

        }

        /* BURBUJAS */

        .bubble{

            position:absolute;

            border-radius:50%;

            filter:blur(10px);

            opacity:0.5;

            animation:float 10s infinite alternate ease-in-out;

        }

        .bubble1{

            width:250px;
            height:250px;

            background:#ffb8df;

            top:-50px;
            left:-50px;

        }

        .bubble2{

            width:300px;
            height:300px;

            background:#bddbff;

            bottom:-80px;
            right:-50px;

            animation-duration:14s;

        }

        @keyframes float{

            0%{

                transform:translateY(0px);

            }

            100%{

                transform:translateY(-40px);

            }

        }

        /* CONTENEDOR */

        .container{

            width:90%;
            max-width:450px;

            background:rgba(255,255,255,0.75);

            backdrop-filter:blur(18px);

            border-radius:35px;

            padding:45px;

            box-shadow:0 15px 40px rgba(0,0,0,0.1);

            position:relative;

            overflow:hidden;

            animation:show 1s ease;

        }

        .container::before{

            content:"";

            position:absolute;

            width:250px;
            height:250px;

            background:linear-gradient(
            45deg,
            #ffd8ef,
            #d6deff,
            #cafff0
            );

            border-radius:50%;

            top:-120px;
            right:-120px;

            animation:rotate 12s linear infinite;

            opacity:0.5;

        }

        @keyframes rotate{

            0%{
                transform:rotate(0deg);
            }

            100%{
                transform:rotate(360deg);
            }

        }

        .container h1{

            text-align:center;

            color:#6277ff;

            margin-bottom:10px;

            position:relative;
            z-index:2;

        }

        .container p{

            text-align:center;

            color:#666;

            margin-bottom:35px;

            line-height:1.7;

            position:relative;
            z-index:2;

        }

        /* FORMULARIO */

        form{

            position:relative;
            z-index:2;

        }

        .input-box{

            margin-bottom:20px;

        }

        .input-box input{

            width:100%;

            padding:16px 20px;

            border:none;

            border-radius:18px;

            background:#f5f7ff;

            font-size:15px;

            outline:none;

            transition:0.3s;

        }

        .input-box input:focus{

            background:white;

            box-shadow:0 0 0 3px rgba(120,140,255,0.2);

        }

        button{

            width:100%;

            padding:17px;

            border:none;

            border-radius:20px;

            background:linear-gradient(
            45deg,
            #7a8cff,
            #ff9fd8
            );

            color:white;

            font-size:17px;
            font-weight:600;

            cursor:pointer;

            transition:0.4s;

            margin-top:10px;

        }

        button:hover{

            transform:translateY(-5px) scale(1.02);

        }

        /* ANIMACION */

        @keyframes show{

            from{

                opacity:0;
                transform:translateY(50px);

            }

            to{

                opacity:1;
                transform:translateY(0);

            }

        }

        /* RESPONSIVE */

        @media(max-width:500px){

            .container{

                padding:35px 25px;

            }

            .container h1{

                font-size:30px;

            }

        }

    </style>

</head>

<body>

    <!-- BURBUJAS -->

    <div class="bubble bubble1"></div>
    <div class="bubble bubble2"></div>

    <!-- CONTENEDOR -->

    <div class="container">

        <h1>

            Registro

        </h1>

        <p>

            Accede a la experiencia interactiva
            de simulación celular e inteligencia artificial.

        </p>

        <!-- FORMULARIO -->

        <form method="POST">

            <div class="input-box">

                <input type="text" name="nombre" placeholder="Nombre completo" required>

            </div>

            <div class="input-box">

                <input type="email" name="correo" placeholder="Correo electrónico" required>

            </div>

            <div class="input-box">

                <input type="text" name="institucion" placeholder="Institución o universidad" required>

            </div>

            <div class="input-box">

                <input type="password" name="clave" placeholder="Contraseña" required>

            </div>

            <button type="submit">

                Ingresar

            </button>

        </form>

    </div>

</body>

</html>