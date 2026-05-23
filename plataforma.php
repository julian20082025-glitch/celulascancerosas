<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CellVision AI</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* =========================
RESET
========================= */

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

html{
scroll-behavior:smooth;
}

body{

background:#f7fbff;
overflow-x:hidden;
color:#222;

}

/* =========================
FONDO
========================= */

body::before{

content:"";

position:fixed;

width:100%;
height:100%;

background:
radial-gradient(circle at top left,#ffd9ef,transparent 30%),
radial-gradient(circle at bottom right,#d7f2ff,transparent 30%),
radial-gradient(circle at center,#e7ddff,transparent 30%),
radial-gradient(circle at top right,#d9ffe9,transparent 30%);

z-index:-10;

animation:bgMove 14s infinite alternate;

}

@keyframes bgMove{

0%{
transform:scale(1);
}

100%{
transform:scale(1.12);
}

}

/* =========================
LOADER
========================= */

#loader{

position:fixed;

width:100%;
height:100vh;

background:#0c1224;

z-index:999999;

display:flex;
justify-content:center;
align-items:center;
flex-direction:column;

color:white;

transition:1s;

}

.loader-circle{

width:160px;
height:160px;

border-radius:50%;

border:7px solid rgba(255,255,255,0.1);

border-top:7px solid #8ea8ff;

animation:spin 1s linear infinite;

margin-bottom:40px;

}

@keyframes spin{

100%{
transform:rotate(360deg);
}

}

.loader-text{

text-align:center;

line-height:2;

animation:pulse 1.5s infinite;

}

@keyframes pulse{

0%{
opacity:0.5;
}

100%{
opacity:1;
}

}

/* =========================
NAVBAR
========================= */

header{

width:100%;

padding:25px 7%;

display:flex;
justify-content:space-between;
align-items:center;

position:fixed;

top:0;
z-index:999;

backdrop-filter:blur(15px);

background:rgba(255,255,255,0.12);

border-bottom:1px solid rgba(255,255,255,0.15);

}

.logo{

font-size:34px;
font-weight:800;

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

transition:0.4s;

}

nav a:hover{

transform:translateY(-4px);

}

/* =========================
HERO
========================= */

.hero{

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;

position:relative;

overflow:hidden;

}

.hero video{

position:absolute;

width:100%;
height:100%;

object-fit:cover;

}

.overlay{

position:absolute;

width:100%;
height:100%;

background:linear-gradient(
to right,
rgba(80,45,120,0.85),
rgba(100,140,255,0.45),
rgba(255,170,220,0.3)
);

z-index:1;

}

.hero-content{

position:relative;
z-index:5;

width:90%;
max-width:1100px;

text-align:center;

}

.hero-content h1{

font-size:clamp(45px,6vw,95px);

line-height:1.1;

color:white;

margin-bottom:30px;

animation:fadeUp 1s ease;

}

.hero-content p{

font-size:clamp(18px,2vw,24px);

color:white;

line-height:1.9;

margin-bottom:40px;

animation:fadeUp 1.5s ease;

}

.hero-buttons{

display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;

}

.hero-buttons button{

padding:18px 42px;

border:none;

border-radius:50px;

font-size:18px;
font-weight:600;

cursor:pointer;

transition:0.5s;

}

.btn1{

background:white;
color:#6375ff;

}

.btn2{

background:rgba(255,255,255,0.15);

color:white;

backdrop-filter:blur(10px);

border:1px solid rgba(255,255,255,0.2);

}

.hero-buttons button:hover{

transform:translateY(-8px) scale(1.05);

}

/* =========================
PARTICULAS
========================= */

.particle{

position:absolute;

border-radius:50%;

filter:blur(10px);

opacity:0.45;

animation:float 10s infinite alternate ease-in-out;

}

.p1{

width:220px;
height:220px;

background:#ffb9e5;

top:10%;
left:5%;

}

.p2{

width:300px;
height:300px;

background:#bfe0ff;

bottom:5%;
right:5%;

}

.p3{

width:180px;
height:180px;

background:#dec8ff;

top:50%;
left:45%;

}

@keyframes float{

0%{
transform:translateY(0px) translateX(0px);
}

100%{
transform:translateY(-40px) translateX(20px);
}

}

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

/* =========================
SECCIONES
========================= */

.section{

padding:120px 7%;

}

.section-title{

font-size:55px;

text-align:center;

color:#6675ff;

margin-bottom:20px;

}

.section-sub{

text-align:center;

max-width:950px;

margin:auto;

line-height:1.8;

color:#666;

margin-bottom:60px;

}

/* =========================
CARDS
========================= */

.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(320px,1fr));

gap:35px;

}

.card{

background:white;

border-radius:35px;

overflow:hidden;

box-shadow:0 15px 45px rgba(0,0,0,0.08);

transition:0.5s;

}

.card:hover{

transform:translateY(-12px);

}

.card img{

width:100%;
height:260px;

object-fit:cover;

transition:0.5s;

}

.card:hover img{

transform:scale(1.08);

}

.card-content{

padding:30px;

}

.card-content h2{

color:#6475ff;

margin-bottom:15px;

}

.card-content p{

line-height:1.8;

color:#666;

}

/* =========================
MICROSCOPIO
========================= */

.microscope-container{

width:100%;
height:750px;

position:relative;

overflow:hidden;

border-radius:40px;

background:linear-gradient(135deg,#eef5ff,#fff0f7,#f2edff);

box-shadow:0 20px 60px rgba(0,0,0,0.08);

}

.cell{

position:absolute;

border-radius:50%;

animation:cellFloat linear infinite;

cursor:pointer;

transition:0.3s;

}

.cell::before{

content:"";

position:absolute;

width:35%;
height:35%;

border-radius:50%;

background:rgba(80,0,120,0.4);

top:32%;
left:32%;

}

.cell:hover{

transform:scale(1.2);

}

@keyframes cellFloat{

from{
transform:translateY(0px);
}

to{
transform:translateY(-80px);
}

}

.lens{

width:240px;
height:240px;

border-radius:50%;

border:10px solid rgba(255,255,255,0.9);

position:absolute;

overflow:hidden;

backdrop-filter:blur(5px);

box-shadow:
0 0 60px rgba(120,160,255,0.6),
inset 0 0 30px rgba(255,255,255,0.7);

pointer-events:none;

z-index:50;

}

.ai-panel{

position:absolute;

top:30px;
right:30px;

width:340px;

background:rgba(255,255,255,0.2);

backdrop-filter:blur(15px);

padding:25px;

border-radius:30px;

border:1px solid rgba(255,255,255,0.2);

z-index:60;

}

.ai-panel h3{

color:#6375ff;

margin-bottom:20px;

font-size:28px;

}

.data-box{

background:white;

padding:15px;

border-radius:18px;

margin-bottom:15px;

}

.data-box span{

display:block;

font-size:14px;

color:#888;

margin-bottom:5px;

}

.data-box strong{

font-size:18px;

color:#444;

}

/* =========================
BOTONES
========================= */

.stress-buttons{

display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;

margin-top:45px;

}

.stress-buttons button{

padding:18px 35px;

border:none;

border-radius:40px;

background:white;

color:#6375ff;

font-weight:600;

cursor:pointer;

transition:0.5s;

box-shadow:0 10px 25px rgba(0,0,0,0.07);

}

.stress-buttons button:hover{

transform:translateY(-6px);

}

/* =========================
TRANSCRIPTOMICA
========================= */

.transcriptomic-layout{

display:grid;

grid-template-columns:2fr 1fr;

gap:30px;

align-items:center;

}

.cluster-container{

width:100%;
height:600px;

border-radius:40px;

background:linear-gradient(135deg,#eef5ff,#fff0f7);

position:relative;

overflow:hidden;

box-shadow:0 20px 60px rgba(0,0,0,0.08);

}

.cluster{

position:absolute;

border-radius:50%;

animation:clusterMove 8s infinite alternate ease-in-out;

cursor:pointer;

}

@keyframes clusterMove{

0%{
transform:translateY(0px);
}

100%{
transform:translateY(-35px);
}

}

.transcriptomic-panel{

background:white;

padding:30px;

border-radius:35px;

box-shadow:0 15px 40px rgba(0,0,0,0.08);

}

.transcriptomic-panel h2{

color:#6475ff;

margin-bottom:25px;

}

.transcript-box{

background:#f6f8ff;

padding:18px;

border-radius:20px;

margin-bottom:15px;

}

.transcript-box span{

display:block;

font-size:14px;

color:#888;

margin-bottom:6px;

}

/* =========================
TABLA
========================= */

.cancer-table-container{

overflow-x:auto;

background:white;

padding:30px;

border-radius:35px;

box-shadow:0 15px 40px rgba(0,0,0,0.08);

}

.cancer-table{

width:100%;

border-collapse:collapse;

min-width:1100px;

}

.cancer-table th{

background:#eef3ff;

padding:20px;

color:#6475ff;

text-align:left;

}

.cancer-table td{

padding:20px;

border-bottom:1px solid #f1f1f1;

line-height:1.8;

color:#555;

}

.cancer-table img{

width:120px;
height:80px;

object-fit:cover;

border-radius:15px;

transition:0.4s;

}

.cancer-table tr:hover img{

transform:scale(1.08);

}

/* =========================
ASISTENTE IA
========================= */

.assistant-container{

display:grid;

grid-template-columns:1fr 1.3fr;

gap:30px;

}

.question-panel{

background:white;

padding:30px;

border-radius:35px;

box-shadow:0 15px 40px rgba(0,0,0,0.08);

display:flex;
flex-direction:column;
gap:15px;

}

.question-panel button{

padding:18px;

border:none;

border-radius:18px;

background:#f5f7ff;

color:#5f73ff;

font-weight:600;

cursor:pointer;

transition:0.4s;

text-align:left;

}

.question-panel button:hover{

transform:translateX(8px);

background:#e8eeff;

}

.assistant-response{

background:white;

padding:40px;

border-radius:35px;

box-shadow:0 15px 40px rgba(0,0,0,0.08);

}

.assistant-response h2{

color:#6375ff;

margin-bottom:25px;

}

#aiAnswer{

line-height:2;

color:#555;

font-size:17px;

animation:fadeAnswer 0.5s ease;

}

@keyframes fadeAnswer{

from{
opacity:0;
transform:translateY(15px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* =========================
FOOTER
========================= */

footer{

padding:50px 7%;

text-align:center;

color:#666;

}

/* =========================
RESPONSIVE
========================= */

@media(max-width:1000px){

nav{
display:none;
}

.transcriptomic-layout,
.assistant-container{

grid-template-columns:1fr;

}

.ai-panel{

position:relative;

top:0;
right:0;

width:100%;

margin-top:30px;

}

}

@media(max-width:700px){

.hero-content h1{
font-size:45px;
}

.hero-buttons button{
width:100%;
}

.lens{
width:180px;
height:180px;
}

.section-title{
font-size:40px;
}

}

</style>

</head>

<body>

<!-- =========================
LOADER
========================= -->

<div id="loader">

<div class="loader-circle"></div>

<div class="loader-text">

<h2>

Initializing CellVision AI...

</h2>

<p>

Loading Transcriptomics...<br>
Analyzing Stemness...<br>
Preparing Tumor Simulation...

</p>

</div>

</div>

<!-- =========================
NAVBAR
========================= -->

<header>

<div class="logo">

CellVision AI

</div>

<nav>

<a href="#">Inicio</a>
<a href="#services">Servicios</a>
<a href="#microscope">Microscopio</a>
<a href="#transcriptomic">Transcriptómica</a>
<a href="#assistant">IA Educativa</a>

</nav>

</header>

<!-- =========================
HERO
========================= -->

<section class="hero">

<video autoplay muted loop>

<source src="https://cdn.pixabay.com/video/2023/01/17/146669-790325749_large.mp4" type="video/mp4">

</video>

<div class="overlay"></div>

<div class="particle p1"></div>
<div class="particle p2"></div>
<div class="particle p3"></div>

<div class="hero-content">

<h1>

Inteligencia Artificial aplicada a células madre cancerosas

</h1>

<p>

Explora transcriptómica,
microambiente tumoral,
plasticidad celular,
hipoxia,
EMT
y simulaciones biomédicas impulsadas por IA.

</p>

<div class="hero-buttons">

<button class="btn1" onclick="scrollMicroscope()">

Explorar Microscopio

</button>

<button class="btn2" onclick="startSimulation()">

Iniciar Simulación IA

</button>

</div>

</div>

</section>

<!-- =========================
SERVICIOS
========================= -->

<section class="section" id="services">

<h1 class="section-title">

Servicios Inteligentes

</h1>

<p class="section-sub">

La plataforma integra microscopía inteligente,
análisis celular,
transcriptómica
y simulaciones biomédicas avanzadas.

</p>

<div class="cards">

<div class="card">

<img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=1200&auto=format&fit=crop">

<div class="card-content">

<h2>

Microscopio IA

</h2>

<p>

La IA detecta transición celular,
stemness,
EMT
y resistencia terapéutica.

</p>

</div>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1530026405186-ed1f139313f8?q=80&w=1200&auto=format&fit=crop">

<div class="card-content">

<h2>

Estrés Celular

</h2>

<p>

Simula hipoxia,
inflamación,
estrés oxidativo
y adaptación tumoral.

</p>

</div>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?q=80&w=1200&auto=format&fit=crop">

<div class="card-content">

<h2>

Panel Educativo IA

</h2>

<p>

Aprende sobre CSC,
CD44,
CD133,
ALDH,
WNT,
TGF-β
y transcriptómica.

</p>

</div>

</div>

</div>

</section>

<!-- =========================
MICROSCOPIO
========================= -->

<section class="section" id="microscope">

<h1 class="section-title">

Microscopio IA Interactivo

</h1>

<p class="section-sub">

Mueve el mouse sobre las células para analizar biomarcadores y estados tumorales.

</p>

<div class="microscope-container" id="microscopeArea">

<div class="lens" id="lens"></div>

<div class="ai-panel">

<h3>

Análisis IA

</h3>

<div class="data-box">

<span>Tipo Celular</span>
<strong id="tipoCelula">CSC Activa</strong>

</div>

<div class="data-box">

<span>Estado</span>
<strong id="estadoCelula">EMT Activa</strong>

</div>

<div class="data-box">

<span>Biomarcadores</span>
<strong id="biomarcadores">CD44 / CD133</strong>

</div>

<div class="data-box">

<span>Microambiente</span>
<strong id="microambiente">Hipoxia Alta</strong>

</div>

<div class="data-box">

<span>Transcriptómica</span>
<strong id="transcriptomica">Cluster Stemness Alta</strong>

</div>

<div class="data-box">

<span>Respuesta Terapéutica</span>
<strong id="respuesta">Alta Resistencia</strong>

</div>

</div>

</div>

<div class="stress-buttons">

<button onclick="stressMode('hipoxia')">Hipoxia</button>
<button onclick="stressMode('terapia')">Terapia</button>
<button onclick="stressMode('inflamacion')">Inflamación</button>
<button onclick="stressMode('metastasis')">Metástasis</button>
<button onclick="stressMode('oxidativo')">Estrés Oxidativo</button>

</div>

</section>

<!-- =========================
TRANSCRIPTOMICA
========================= -->

<section class="section" id="transcriptomic">

<h1 class="section-title">

Transcriptómica IA Interactiva

</h1>

<p class="section-sub">

Explora agrupamientos celulares simulados mediante transcriptómica de célula única.

</p>

<div class="transcriptomic-layout">

<div class="cluster-container" id="clusterContainer"></div>

<div class="transcriptomic-panel">

<h2>

Análisis Transcriptómico

</h2>

<div class="transcript-box">

<span>Cluster Detectado</span>
<strong id="clusterName">Cluster 7 CSC</strong>

</div>

<div class="transcript-box">

<span>Stemness</span>
<strong id="clusterStemness">92% Alta</strong>

</div>

<div class="transcript-box">

<span>Biomarcadores</span>
<strong id="clusterMarkers">CD44 / ALDH / CD133</strong>

</div>

<div class="transcript-box">

<span>Microambiente</span>
<strong id="clusterEnv">Hipoxia Elevada</strong>

</div>

<div class="transcript-box">

<span>Estado</span>
<strong id="clusterState">EMT Activa</strong>

</div>

<div class="transcript-box">

<span>Respuesta Terapéutica</span>
<strong id="clusterResponse">Alta Resistencia</strong>

</div>

</div>

</div>

</section>

<!-- =========================
TABLA
========================= -->

<section class="section">

<h1 class="section-title">

Tipos de Células Cancerígenas

</h1>

<p class="section-sub">

Clasificación biomédica de subclones tumorales y estados celulares.

</p>

<div class="cancer-table-container">

<table class="cancer-table">

<thead>

<tr>

<th>Imagen</th>
<th>Tipo Celular</th>
<th>Descripción</th>
<th>Biomarcadores</th>
<th>Comportamiento</th>

</tr>

</thead>

<tbody>

<tr>

<td><img src="https://images.unsplash.com/photo-1532187643603-ba119ca4109e?q=80&w=1200&auto=format&fit=crop"></td>

<td>CSC Activa</td>

<td>Células madre cancerosas con autorrenovación y capacidad metastásica.</td>

<td>CD44 / CD133 / ALDH</td>

<td>Alta resistencia terapéutica</td>

</tr>

<tr>

<td><img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=1200&auto=format&fit=crop"></td>

<td>Célula EMT</td>

<td>Transición epitelio mesénquima asociada a invasión tumoral.</td>

<td>Vimentina / SNAI1</td>

<td>Migración tumoral</td>

</tr>

<tr>

<td><img src="https://images.unsplash.com/photo-1530026405186-ed1f139313f8?q=80&w=1200&auto=format&fit=crop"></td>

<td>CSC Quiescente</td>

<td>Subclones capaces de reactivarse después del tratamiento.</td>

<td>ALDH / PD-L1</td>

<td>Persistencia tumoral</td>

</tr>

<tr>

<td><img src="https://images.unsplash.com/photo-1581093458791-9f3c3900df4b?q=80&w=1200&auto=format&fit=crop"></td>

<td>Subclon Hipóxico</td>

<td>Células adaptadas a bajos niveles de oxígeno.</td>

<td>HIF-1α / VEGF</td>

<td>Adaptación metabólica</td>

</tr>

<tr>

<td><img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1200&auto=format&fit=crop"></td>

<td>CSC Metastásica</td>

<td>Subclones agresivos con alta capacidad invasiva.</td>

<td>CD44 / CXCR4</td>

<td>Metástasis avanzada</td>

</tr>

</tbody>

</table>

</div>

</section>

<!-- =========================
ASISTENTE IA
========================= -->

<section class="section" id="assistant">

<h1 class="section-title">

Asistente IA Educativo

</h1>

<p class="section-sub">

Selecciona preguntas guiadas para aprender biología tumoral y genética celular.

</p>

<div class="assistant-container">

<div class="question-panel">

<button onclick="askAI('stemness')">¿Qué es Stemness?</button>
<button onclick="askAI('csc')">¿Qué son las CSC?</button>
<button onclick="askAI('cd44')">¿Cómo funciona CD44?</button>
<button onclick="askAI('emt')">¿Qué es EMT?</button>
<button onclick="askAI('hipoxia')">¿Qué hace la hipoxia?</button>
<button onclick="askAI('tgf')">¿Qué hace TGF-β?</button>
<button onclick="askAI('wnt')">¿Cómo actúa WNT?</button>
<button onclick="askAI('hif')">¿Qué hace HIF-1α?</button>
<button onclick="askAI('metastasis')">¿Cómo ocurre la metástasis?</button>
<button onclick="askAI('transcriptomica')">¿Qué es transcriptómica?</button>
<button onclick="askAI('quiescencia')">¿Qué es quiescencia?</button>
<button onclick="askAI('heterogeneidad')">¿Qué es heterogeneidad tumoral?</button>
<button onclick="askAI('resistencia')">¿Cómo resisten terapias?</button>
<button onclick="askAI('biomarcadores')">¿Qué son biomarcadores?</button>
<button onclick="askAI('microambiente')">¿Qué es microambiente tumoral?</button>

</div>

<div class="assistant-response">

<h2>

Respuesta IA

</h2>

<div id="aiAnswer">

Selecciona una pregunta para comenzar la exploración biomédica.

</div>

</div>

</div>

</section>

<footer>

© 2026 CellVision AI | Plataforma Biomédica IA

</footer>

<script>

/* =========================
LOADER
========================= */

window.addEventListener("load",()=>{

setTimeout(()=>{

document.getElementById("loader").style.opacity="0";

setTimeout(()=>{

document.getElementById("loader").style.display="none";

},1000);

},3000);

});

/* =========================
SCROLL
========================= */

function scrollMicroscope(){

document.getElementById("microscope").scrollIntoView({
behavior:"smooth"
});

}

/* =========================
MICROSCOPIO
========================= */

const area = document.getElementById("microscopeArea");
const lens = document.getElementById("lens");

area.addEventListener("mousemove",(e)=>{

const rect = area.getBoundingClientRect();

const x = e.clientX - rect.left;
const y = e.clientY - rect.top;

lens.style.left = x - 120 + "px";
lens.style.top = y - 120 + "px";

});

/* =========================
CELULAS
========================= */

for(let i=0;i<45;i++){

let cell = document.createElement("div");

cell.classList.add("cell");

let size = Math.random()*60+40;

cell.style.width = size+"px";
cell.style.height = size+"px";

cell.style.left = Math.random()*100+"%";
cell.style.top = Math.random()*100+"%";

const colors = [
"#ffb8de",
"#b9d7ff",
"#d7c2ff",
"#c9ffe4"
];

cell.style.background =
colors[Math.floor(Math.random()*colors.length)];

cell.style.animationDuration =
(Math.random()*8+5)+"s";

cell.addEventListener("mouseenter",()=>{

analyzeCell();

});

area.appendChild(cell);

}

/* =========================
ANALISIS IA
========================= */

const tipos = [
"CSC Activa",
"Célula EMT",
"CSC Quiescente",
"Subclon Resistente"
];

const estados = [
"EMT Activa",
"Plasticidad Alta",
"Metástasis",
"Quiescencia"
];

const markers = [
"CD44 / CD133",
"ALDH Elevado",
"PD-L1 Alto",
"Vimentina Alta"
];

const envs = [
"Hipoxia Alta",
"TGF-β Elevado",
"WNT Activado",
"HIF-1α Detectado"
];

const transcript = [
"Cluster Stemness Alta",
"Subclon EMT",
"Cluster Hipóxico",
"Single Cell RNA"
];

const responses = [
"Alta Resistencia",
"Evasión Inmune",
"Adaptación Metabólica",
"Persistencia Tumoral"
];

function analyzeCell(){

document.getElementById("tipoCelula").innerText =
tipos[Math.floor(Math.random()*tipos.length)];

document.getElementById("estadoCelula").innerText =
estados[Math.floor(Math.random()*estados.length)];

document.getElementById("biomarcadores").innerText =
markers[Math.floor(Math.random()*markers.length)];

document.getElementById("microambiente").innerText =
envs[Math.floor(Math.random()*envs.length)];

document.getElementById("transcriptomica").innerText =
transcript[Math.floor(Math.random()*transcript.length)];

document.getElementById("respuesta").innerText =
responses[Math.floor(Math.random()*responses.length)];

}

/* =========================
SIMULACION
========================= */

function startSimulation(){

const cells = document.querySelectorAll(".cell");

cells.forEach(cell=>{

cell.style.boxShadow =
"0 0 30px rgba(255,0,120,0.4)";

});

}

/* =========================
ESTRES
========================= */

function stressMode(mode){

const cells = document.querySelectorAll(".cell");

if(mode==="hipoxia"){

cells.forEach(cell=>{
cell.style.background="#ff9fd0";
});

}

if(mode==="terapia"){

cells.forEach(cell=>{
cell.style.background="#b9d7ff";
});

}

if(mode==="inflamacion"){

cells.forEach(cell=>{
cell.style.background="#ffe6a8";
});

}

if(mode==="metastasis"){

cells.forEach(cell=>{
cell.style.background="#ff8f8f";
});

}

if(mode==="oxidativo"){

cells.forEach(cell=>{
cell.style.background="#cfffcb";
});

}

}

/* =========================
TRANSCRIPTOMICA
========================= */

const clusterData = [

{
name:"Cluster 7 CSC",
stemness:"92% Alta",
markers:"CD44 / ALDH / CD133",
env:"Hipoxia Elevada",
state:"EMT Activa",
response:"Alta Resistencia"
},

{
name:"Cluster Hipóxico",
stemness:"81% Media",
markers:"HIF-1α / VEGF",
env:"Microambiente Hipóxico",
state:"Plasticidad Alta",
response:"Adaptación Metabólica"
},

{
name:"Subclon EMT",
stemness:"89% Alta",
markers:"Vimentina / SNAI1",
env:"TGF-β Elevado",
state:"Migración Tumoral",
response:"Invasión Elevada"
}

];

const container = document.getElementById("clusterContainer");

for(let i=0;i<70;i++){

let cluster = document.createElement("div");

cluster.classList.add("cluster");

let size = Math.random()*18+8;

cluster.style.width = size+"px";
cluster.style.height = size+"px";

cluster.style.left = Math.random()*100+"%";
cluster.style.top = Math.random()*100+"%";

const colors = [
"#ffb8de",
"#b9d7ff",
"#d7c2ff",
"#c9ffe4"
];

cluster.style.background =
colors[Math.floor(Math.random()*colors.length)];

cluster.style.boxShadow =
"0 0 20px rgba(255,255,255,0.6)";

cluster.addEventListener("mouseenter",()=>{

const random =
clusterData[Math.floor(Math.random()*clusterData.length)];

document.getElementById("clusterName").innerText =
random.name;

document.getElementById("clusterStemness").innerText =
random.stemness;

document.getElementById("clusterMarkers").innerText =
random.markers;

document.getElementById("clusterEnv").innerText =
random.env;

document.getElementById("clusterState").innerText =
random.state;

document.getElementById("clusterResponse").innerText =
random.response;

});

container.appendChild(cluster);

}

/* =========================
ASISTENTE IA
========================= */

function askAI(topic){

const answer = document.getElementById("aiAnswer");

const data = {

stemness:
"Stemness representa propiedades de autorrenovación y plasticidad presentes en células madre cancerosas.",

csc:
"Las CSC mantienen heterogeneidad tumoral y favorecen resistencia terapéutica y metástasis.",

cd44:
"CD44 participa en adhesión celular, migración tumoral y stemness.",

emt:
"La EMT permite movilidad celular e invasión metastásica.",

hipoxia:
"La hipoxia activa HIF-1α y favorece adaptación metabólica.",

tgf:
"TGF-β regula EMT y progresión tumoral.",

wnt:
"La vía WNT participa en autorrenovación celular.",

hif:
"HIF-1α favorece invasión y resistencia terapéutica.",

metastasis:
"La metástasis ocurre cuando células tumorales colonizan otros órganos.",

transcriptomica:
"La transcriptómica analiza ARN y agrupamientos celulares.",

quiescencia:
"La quiescencia permite supervivencia celular temporal.",

heterogeneidad:
"La heterogeneidad tumoral implica múltiples subclones.",

resistencia:
"Las CSC resisten terapias mediante reparación ADN y evasión inmune.",

biomarcadores:
"Los biomarcadores identifican estados celulares tumorales.",

microambiente:
"El microambiente tumoral regula adaptación y progresión celular."

};

answer.innerHTML = data[topic];

}

</script>

</body>

</html> 