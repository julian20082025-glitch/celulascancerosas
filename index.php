<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CellVision AI</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{

            background:#f8fbff;
            overflow-x:hidden;
            color:#222;

        }

        /* FONDO GENERAL */

        body::before{

            content:"";
            position:fixed;
            width:100%;
            height:100%;

            background:
            radial-gradient(circle at top left,#ffd6ec,transparent 30%),
            radial-gradient(circle at bottom right,#d9f4ff,transparent 30%),
            radial-gradient(circle at center,#e7ddff,transparent 30%);

            z-index:-2;

            animation:fondoMove 12s infinite alternate;

        }

        @keyframes fondoMove{

            0%{
                transform:scale(1);
            }

            100%{
                transform:scale(1.15);
            }

        }

        /* NAVBAR */

        header{

            width:100%;
            padding:25px 7%;

            display:flex;
            justify-content:space-between;
            align-items:center;

            position:absolute;
            z-index:10;

        }

        .logo{

            font-size:32px;
            font-weight:700;

            color:white;

        }

        nav{

            display:flex;
            gap:25px;

        }

        nav a{

            text-decoration:none;
            color:white;
            font-weight:500;

            transition:0.3s;

        }

        nav a:hover{

            opacity:0.7;

        }

        /* HERO */

        .hero{

            width:100%;
            min-height:100vh;

            position:relative;

            display:flex;
            justify-content:center;
            align-items:center;

            overflow:hidden;

        }

        /* IMAGEN DE FONDO */

        .hero-image{

            position:absolute;
            width:100%;
            height:100%;

            overflow:hidden;

        }

        .hero-image img{

            width:100%;
            height:100%;
            object-fit:cover;

            animation:zoomHero 12s infinite alternate;

            transition:0.5s;

        }

        .hero:hover .hero-image img{

            transform:scale(1.08);

        }

        @keyframes zoomHero{

            0%{
                transform:scale(1);
            }

            100%{
                transform:scale(1.12);
            }

        }

        /* CAPA OSCURA */

        .overlay{

            position:absolute;
            width:100%;
            height:100%;

            background:linear-gradient(
            to right,
            rgba(77,50,120,0.7),
            rgba(85,110,255,0.45),
            rgba(255,160,220,0.35)
            );

            z-index:1;

        }

        /* EFECTOS PASTEL */

        .bubble{

            position:absolute;
            border-radius:50%;
            filter:blur(10px);

            animation:float 10s infinite alternate ease-in-out;

            opacity:0.5;

        }

        .bubble1{

            width:220px;
            height:220px;

            background:#ffb8e6;

            top:10%;
            left:5%;

        }

        .bubble2{

            width:300px;
            height:300px;

            background:#b9d7ff;

            bottom:5%;
            right:5%;

            animation-duration:14s;

        }

        .bubble3{

            width:180px;
            height:180px;

            background:#d9c3ff;

            top:50%;
            left:45%;

            animation-duration:9s;

        }

        @keyframes float{

            0%{

                transform:translateY(0px) translateX(0px);

            }

            100%{

                transform:translateY(-40px) translateX(20px);

            }

        }

        /* TEXTO */

        .hero-content{

            position:relative;
            z-index:5;

            text-align:center;

            width:90%;
            max-width:1000px;

            padding:20px;

        }

        .hero-content h1{

            color:white;

            font-size:clamp(40px,6vw,80px);

            line-height:1.1;

            margin-bottom:25px;

            animation:fadeUp 1s ease;

        }

        .hero-content p{

            color:white;

            font-size:clamp(16px,2vw,22px);

            line-height:1.8;

            margin-bottom:40px;

            animation:fadeUp 1.5s ease;

        }

        .hero-content button{

            padding:18px 45px;

            border:none;

            border-radius:50px;

            background:white;

            color:#5a68ff;

            font-size:18px;
            font-weight:600;

            cursor:pointer;

            transition:0.4s;

            animation:fadeUp 2s ease;

        }

        .hero-content button:hover{

            transform:translateY(-6px) scale(1.05);

            background:#f2f2ff;

        }

        /* SERVICIOS */

        .services{

            width:100%;

            padding:90px 7%;

            display:grid;

            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

            gap:35px;

        }

        .card{

            position:relative;

            overflow:hidden;

            border-radius:30px;

            background:white;

            box-shadow:0 15px 40px rgba(0,0,0,0.08);

            transition:0.5s;

        }

        .card:hover{

            transform:translateY(-12px) scale(1.02);

        }

        /* EFECTO ANIMADO */

        .card::before{

            content:"";

            position:absolute;

            width:300px;
            height:300px;

            background:linear-gradient(
            45deg,
            #ffd1ea,
            #d6dcff,
            #c9fff2
            );

            border-radius:50%;

            top:-150px;
            right:-120px;

            animation:rotateColor 10s linear infinite;

            opacity:0.5;

        }

        @keyframes rotateColor{

            0%{
                transform:rotate(0deg);
            }

            100%{
                transform:rotate(360deg);
            }

        }

        .card-image{

            width:100%;
            height:250px;

            overflow:hidden;

            position:relative;

        }

        .card-image img{

            width:100%;
            height:100%;

            object-fit:cover;

            transition:0.6s;

        }

        .card:hover .card-image img{

            transform:scale(1.1) rotate(2deg);

        }

        .card-content{

            padding:30px;

            position:relative;
            z-index:2;

        }

        .card-content h2{

            color:#6277ff;

            margin-bottom:15px;

            font-size:28px;

        }

        .card-content p{

            color:#666;

            line-height:1.8;

            font-size:16px;

        }

        /* ANIMACIONES */

        @keyframes fadeUp{

            from{

                opacity:0;
                transform:translateY(40px);

            }

            to{

                opacity:1;
                transform:translateY(0);

            }

        }

        /* RESPONSIVE */

        @media(max-width:900px){

            header{

                padding:20px 5%;

            }

            nav{

                display:none;

            }

            .hero{

                min-height:95vh;

            }

            .services{

                padding:70px 5%;

            }

            .card-image{

                height:220px;

            }

        }

        @media(max-width:500px){

            .hero-content h1{

                font-size:38px;

            }

            .hero-content p{

                font-size:16px;

            }

            .hero-content button{

                width:100%;

            }

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <header>

        <div class="logo">

            CellVision AI

        </div>

        <nav>

            <a href="#">Inicio</a>
            <a href="#">Servicios</a>
            <a href="#">IA</a>
            <a href="#">Microscopio</a>

        </nav>

    </header>

    <!-- HERO -->

    <section class="hero">

        <div class="hero-image">

            <img src="https://images.unsplash.com/photo-1532187643603-ba119ca4109e?q=80&w=1400&auto=format&fit=crop" alt="Biologia">

        </div>

        <div class="overlay"></div>

        <!-- EFECTOS -->

        <div class="bubble bubble1"></div>
        <div class="bubble bubble2"></div>
        <div class="bubble bubble3"></div>

        <!-- TEXTO -->

        <div class="hero-content">

            <h1>

                Inteligencia Artificial aplicada al estudio celular

            </h1>

            <p>

                Explora simulaciones tumorales,
                microscopios inteligentes,
                análisis celulares y experiencias
                educativas impulsadas por IA.

            </p>

            <button onclick="acceder()">

                Acceder

            </button>

        </div>

    </section>

    <!-- SERVICIOS -->

    <section class="services">

        <!-- CARD 1 -->

        <div class="card">

            <div class="card-image">

                <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=1200&auto=format&fit=crop" alt="Microscopio">

            </div>

            <div class="card-content">

                <h2>

                    Microscopio IA

                </h2>

                <p>

                    Observa células simuladas y permite
                    que la inteligencia artificial detecte
                    transiciones y comportamientos celulares.

                </p>

            </div>

        </div>

        <!-- CARD 2 -->

        <div class="card">

            <div class="card-image">

                <img src="https://images.unsplash.com/photo-1530026405186-ed1f139313f8?q=80&w=1200&auto=format&fit=crop" alt="Simulacion">

            </div>

            <div class="card-content">

                <h2>

                    Simulación Celular

                </h2>

                <p>

                    Analiza cómo reaccionan las células
                    ante hipoxia, estrés terapéutico
                    y cambios del microambiente tumoral.

                </p>

            </div>

        </div>

        <!-- CARD 3 -->

        <div class="card">

            <div class="card-image">

                <img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?q=80&w=1200&auto=format&fit=crop" alt="Panel">

            </div>

            <div class="card-content">

                <h2>

                    Panel Educativo

                </h2>

                <p>

                    Aprende sobre stemness,
                    biomarcadores,
                    heterogeneidad tumoral
                    y plasticidad celular.

                </p>

            </div>

        </div>

    </section>

    <script>

        function acceder(){

            window.location.href = "registro.php";

        }

    </script>

</body>

</html>