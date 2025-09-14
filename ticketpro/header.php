<header class="main-header">
    <a href="inicio.php" class="logo">

        <img src="images/logo_ticketpro.png">

    </a>

    <nav>
        <ul class="enlaces_menu">
            <li><a href="busqueda.php?seccion=conciertos">Conciertos</a></li>
            <li><a href="busqueda.php?seccion=deportes">Deportes</a></li>
            <li><a href="busqueda.php?seccion=teatro">Teatro y Cine</a></li>
            <li><a href="busqueda.php?seccion=familia">Familia</a></li>
            <li><a href="busqueda.php?seccion=vip">Entradas VIP</a></li>
        </ul>
    </nav>
    
    <div class="usuario">
        <form class="busqueda" action="busqueda.php" method="POST">
            <div class="fechas">
                <div class="fecha_interior">
                    <label for="desde">Desde:</label>
                    <input type="date" id="fecha_inicio" name="desde">
                </div>
              
                <div class="fecha_interior">
                    <label for="hasta">Hasta:</label>
                    <input type="date" id="fecha_fin" name="hasta">
                </div>
            </div>
            <input type="text" placeholder="Buscar eventos, artistas, recinto..." name= "busqueda">
            <button type="submit">🔍</button>
        </form>
        <a href="acceso" class="acceso">Aceso/Registro</a>
        <a href="vender-entradas" class="boton_vender">Vender Entradas</a>
    </div>
</header>