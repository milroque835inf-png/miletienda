
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Hombres - SPORTWEAR</title>

<style>

body{
    font-family:Arial, sans-serif;
    margin:0;
    background:#f5f5f5;
}

header{
    background:#111827;
    color:white;
    text-align:center;
    padding:30px;
}

h1{
    margin:0;
}

.contenedor{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin-top:40px;
}

.producto{
    background:white;
    width:280px;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

.producto img{
    width:100%;
    height:250px;
    object-fit:cover;
}

.producto h3{
    text-align:center;
}

.precio{
    color:red;
    font-size:20px;
    font-weight:bold;
    text-align:center;
}

button{
    width:100%;
    padding:12px;
    background:#111827;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#EF4444;
}

.volver{
    display:block;
    width:200px;
    margin:30px auto;
    text-align:center;
    text-decoration:none;
    background:#EF4444;
    color:white;
    padding:12px;
    border-radius:30px;
}

</style>

</head>
<body>

<header>
    <h1>ROPA DEPORTIVA PARA MUJERES</h1>
    <p>Los mejores productos deportivos para ti</p>
</header>

<div class="contenedor">

    <div class="producto">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800">
        <h3>Conjunto Deportivo</h3>
        <p class="precio">Bs. 180</p>
        <button>Comprar</button>
    </div>
    <div class="contenedor">

    <div class="producto">
        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800">
        <h3>Leggings Fitness</h3>
        <p class="precio">Bs. 140</p>
        <button>Comprar</button>
    </div>

    <div class="producto">
        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=800">
        <h3>Polera Sport Mujer</h3>
        <p class="precio">Bs. 120</p>
        <button>Comprar</button>
    </div>
    <div class="producto">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800">
        <h3>Conjunto Deportivo</h3>
        <p class="precio">Bs. 180</p>
        <button>Comprar</button>
    </div>
</div>


<a href="principal.php" class="volver">
⬅ Volver al Inicio
</a>

</body>
</html>

