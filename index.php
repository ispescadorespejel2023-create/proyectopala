<?php 
session_start(); 
function safeInput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Elite Motors | Autos Deportivos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bello.css">
</head>
<body>

    <div id="notification" class="hidden">🎉 ¡Felicidades! Compra realizada con éxito.</div>

<header>
    <h1>ELITE MOTORS</h1>
    <!-- Botón de Hamburguesa Móvil -->
    <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <!-- Menú de Navegación -->
    <nav id="main-nav">
        <a href="#" id="btn-nav-registro" style="<?php echo isset($_SESSION['usuario_id']) ? 'display:none;' : ''; ?>">Registro</a>
        <a href="#" id="btn-nav-login" data-logged="<?php echo isset($_SESSION['usuario_id']) ? 'true' : 'false'; ?>">
            <?php echo isset($_SESSION['usuario_id']) ? 'Cerrar Sesión (' . safeInput($_SESSION['usuario_nombre']) . ')' : 'Inicio'; ?>
        </a>
        <a href="#">Marcas</a>
        <a href="#">Inventario</a>
        <a href="#">Contacto</a>
    </nav>
</header>

<section class="hero">
    <h2>20 Años de Excelencia en Autos Deportivos de Lujo</h2>
</section>

<section class="section">
    <h2>Marcas Exclusivas</h2>
    <div class="brands">
        <div class="brand">Ferrari</div>
        <div class="brand">Lamborghini</div>
        <div class="brand">McLaren</div>
        <div class="brand">Pagani</div>
        <div class="brand">Porsche</div>
        <div class="brand">Aston Martin</div>
        <div class="brand">Nissan</div>
        <div class="brand">Rolls-Royce</div>
        <div class="brand">Bugatti</div>
        <div class="brand">BMW</div>
    </div>
</section>

<section class="section">
    <h2>Modelos Destacados</h2>
    <div class="cars">
        <div class="car">
            <img src="https://res.cloudinary.com/unix-center/image/upload/c_limit,dpr_3.0,f_auto,fl_progressive,g_center,h_240,q_auto:good,w_385/fl7hxq9rczontkgsvvw0.jpg" alt="Ferrari">
            <div class="car-info">
                <h3>Ferrari SF90</h3>
                <p>Potencia híbrida con diseño icónico italiano.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://images.unsplash.com/photo-1511919884226-fd3cad34687c" alt="Lamborghini">
            <div class="car-info">
                <h3>Lamborghini Aventador</h3>
                <p>Agresividad, velocidad y lujo sin límites.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888" alt="McLaren">
            <div class="car-info">
                <h3>McLaren 720S</h3>
                <p>Ingeniería británica de alto rendimiento.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://images.unsplash.com/photo-1614200179396-2bdb77ebf81b" alt="Porsche">
            <div class="car-info">
                <h3>Porsche 911 Turbo</h3>
                <p>Elegancia clásica con potencia moderna.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car"> 
            <img src="https://www.amalgamcollection.com/cdn/shop/files/M6302-SN4_marketing_photo_52_-_Landscape_edit_2000x850_crop_center.jpg?v=1754663678" alt="Alcon">
            <div class="car-info">
               <h3>Alcon Sports</h3>
               <p>Lujo de detalle en solo el diseño.</p>
               <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://anthonysdiecasts.com.au/cdn/shop/files/619598594_1208568864727761_2469613637199656301_n_580x.jpg?v=1769741526" alt="Nissan">
            <div class="car-info">
                <h3>Nissan Skyline</h3>
                <p>Absolute Cinema.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://www.elcarrocolombiano.com/wp-content/uploads/2025/02/20250219-ROLLS-ROYCE-BLACK-BADGE-SPECTRE-PORTADA.jpg" alt="Rolls">
            <div class="car-info">
                <h3>Rolls Spectre</h3>
                <p>Un auto con lujo de detalle y por supuesto eléctrico.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://autoproyecto.com/wp-content/uploads/2023/03/interior-8.jpg" alt="Pagani">
            <div class="car-info">
                <h3>Pagani Huayra Dinamica Evo</h3>
                <p>100% velocidad pura y única.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
        <div class="car">
            <img src="https://www.gran-turismo.com/images/c/i1As0qc3TjAG1SB.jpg" alt="Bugatti">
            <div class="car-info">
                <h3>Bugatti Chiron Super Sports</h3> 
                <p>Más de 1600 caballos de pura fuerza bruta.</p> 
                <button class="btn-buy">Comprar</button>    
            </div>
        </div>
        <div class="car">
            <img src="https://hips.hearstapps.com/hmg-prod/images/bmw-i8-coupe-2019-1600-02-1579192194.jpg" alt="BMW">
            <div class="car-info">
                <h3>BMW I8</h3>
                <p>Pura velocidad de ingeniería y tecnología de punta.</p>
                <button class="btn-buy">Comprar</button>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 Elite Motors | 20 años de experiencia en autos deportivos de lujo</p>
</footer>

<div id="modal-registro" class="modal">
    <div class="modal-content">
        <span class="close-modal" data-close="modal-registro">&times;</span>
        <h2>Crear Cuenta Premium</h2>
        <form id="form-registro">
            <label>Nombre Completo</label>
            <input type="text" name="nombre" required placeholder="Tu nombre">
            <label>Correo Electrónico</label>
            <input type="email" name="email" required placeholder="correo@ejemplo.com">
            <label>Contraseña</label>
            <input type="password" name="password" required placeholder="••••••••">
            <button type="submit" class="btn-submit">Registrarse</button>
        </form>
    </div>
</div>

<div id="modal-login" class="modal">
    <div class="modal-content">
        <span class="close-modal" data-close="modal-login">&times;</span>
        <h2>Iniciar Sesión</h2>
        <form id="form-login">
            <label>Correo Electrónico</label>
            <input type="email" name="email" required placeholder="correo@ejemplo.com">
            <label>Contraseña</label>
            <input type="password" name="password" required placeholder="••••••••">
            <button type="submit" class="btn-submit">Ingresar</button>
        </form>
    </div>
</div>

<script src="anima.js"></script>
</body>
</html>
