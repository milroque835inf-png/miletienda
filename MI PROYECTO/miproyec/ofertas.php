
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
<div class="card">
<div class="descuento">25% OFF</div>
<img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800">
<h3>Leggings Deportivos</h3>
<p class="antiguo">Bs. 200</p>
<p class="nuevo">Bs. 150</p>
</div>

<div class="card">
<div class="descuento">35% OFF</div>
<img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800">
<h3>Conjunto Fitness</h3>
<p class="antiguo">Bs. 300</p>
<p class="nuevo">Bs. 195</p>
</div>

<div class="card">
<div class="descuento">10% OFF</div>
<img src="https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?w=800">
<h3>Short Deportivo</h3>
<p class="antiguo">Bs. 100</p>
<p class="nuevo">Bs. 90</p>
</div>

<div class="card">
<div class="descuento">40% OFF</div>
<img src="https://images.unsplash.com/photo-1523398002811-999ca8dec234?w=800">
<h3>Chaqueta Running</h3>
<p class="antiguo">Bs. 350</p>
<p class="nuevo">Bs. 210</p>
</div>

<div class="card">
<div class="descuento">15% OFF</div>
<img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800">
<h3>Camiseta Sport</h3>
<p class="antiguo">Bs. 140</p>
<p class="nuevo">Bs. 119</p>
</div>

<div class="card">
<div class="descuento">30% OFF</div>
<img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800">
<h3>Zapatillas Deportivas</h3>
<p class="antiguo">Bs. 600</p>
<p class="nuevo">Bs. 420</p>
</div>
<a href="principal.php" class="volver">
⬅ Volver al Inicio
</a>

</body>
</html>

