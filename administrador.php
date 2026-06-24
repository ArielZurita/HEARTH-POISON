```html
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Hearth Poison</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#050505;
    color:white;
    font-family:'Inter',sans-serif;
}

/* HEADER */

.panel-header{
    text-align:center;
    padding:100px 20px 60px;
}

.panel-header h1{
    font-family:'Cormorant Garamond',serif;
    font-size:5rem;
    font-weight:500;
    letter-spacing:2px;
}

.panel-header p{
    margin-top:10px;
    color:#9a9a9a;
    text-transform:uppercase;
    letter-spacing:4px;
    font-size:.85rem;
}

/* CARDS */

nav{
    max-width:1400px;
    margin:auto;
    padding:0 50px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:35px;
}

.card{
    background:linear-gradient(180deg,#111,#080808);
    border:1px solid rgba(255,255,255,.05);
    border-radius:30px;
    overflow:hidden;
    transition:.4s;
}

.card:hover{
    transform:translateY(-10px);
    border-color:#742332;
    box-shadow:
    0 20px 50px rgba(0,0,0,.5),
    0 0 30px rgba(116,35,50,.2);
}

/* HERO DE LA CARD */

.card-top{
    height:220px;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    radial-gradient(circle at center,
    rgba(116,35,50,.25),
    transparent 70%),
    #0a0a0a;

    border-bottom:1px solid rgba(255,255,255,.05);
}

.card-top span{
    font-family:'Cormorant Garamond',serif;
    font-size:6rem;
    color:rgba(255,255,255,.9);
}

/* CONTENIDO */

.card h3{
    font-family:'Cormorant Garamond',serif;
    font-size:2rem;
    font-weight:500;
    padding:25px 30px 15px;
}

.card a{
    display:block;
    text-decoration:none;
    color:#b5b5b5;
    padding:12px 30px;
    transition:.3s;
}

.card a:hover{
    color:white;
    padding-left:40px;
}

/* PANEL INFO */

section{
    max-width:1200px;
    margin:100px auto;
    padding:80px 60px;
    border-radius:30px;
    background:linear-gradient(180deg,#111,#080808);
    border:1px solid rgba(255,255,255,.05);
    text-align:center;
}

section h2{
    font-family:'Cormorant Garamond',serif;
    font-size:4rem;
    font-weight:400;
    margin-bottom:15px;
}

section p{
    max-width:700px;
    margin:auto;
    color:#a6a6a6;
    line-height:1.9;
}

/* MINI STATS */

.stats{
    margin-top:50px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.stat{
    padding:30px;
    background:#0d0d0d;
    border-radius:20px;
    border:1px solid rgba(255,255,255,.05);
}

.stat h4{
    font-family:'Cormorant Garamond',serif;
    font-size:2rem;
    margin-bottom:10px;
}

.stat p{
    font-size:.9rem;
}

/* RESPONSIVE */

@media(max-width:900px){

    .panel-header h1{
        font-size:3.5rem;
    }

    nav{
        padding:0 20px;
    }

    section{
        margin:70px 20px;
        padding:50px 25px;
    }

    section h2{
        font-size:2.8rem;
    }

    .stats{
        grid-template-columns:1fr;
    }

}

</style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="panel-header">
    <h1>HEARTH POISON</h1>
    <p>Panel Administrativo</p>
</div>

<nav>

    <div class="card">

        <div class="card-top">
            <span>U</span>
        </div>

        <h3>Administración de Usuarios</h3>

        <a href="usuario/crearusuario.php">→ Registrar Usuario</a>
        <a href="">→ Eliminar Usuario</a>

    </div>

    <div class="card">

        <div class="card-top">
            <span>R</span>
        </div>

        <h3>Control de Accesos</h3>

        <a href="">→ Gestionar Roles</a>
        <a href="usuario/leerusuario.php">→ Ver Usuarios</a>

    </div>

    <div class="card">

        <div class="card-top">
            <span>P</span>
        </div>

        <h3>Catálogo de Fragancias</h3>

        <a href="productos/crearproducto.php">→ Registrar Producto</a>
        <a href="productos/leerproducto.php">→ Ver Productos</a>

    </div>

</nav>

<section>

    <h2>Panel de Control</h2>

    <p>
        Administra usuarios, productos y operaciones de Hearth Poison
        desde una plataforma diseñada para mantener el control total
        de la experiencia de lujo de la marca.
    </p>

    <div class="stats">

        <div class="stat">
            <h4>Usuarios</h4>
            <p>Gestión completa de cuentas y accesos.</p>
        </div>

        <div class="stat">
            <h4>Productos</h4>
            <p>Administración del catálogo de fragancias.</p>
        </div>

        <div class="stat">
            <h4>Sistema</h4>
            <p>Control centralizado de operaciones.</p>
        </div>

    </div>

</section>

<?php include 'footer.php'; ?>

</body>
</html>
```
