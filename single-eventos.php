<?php
/**
 * PÁGINA INDIVIDUAL: DETALLE DEL EVENTO
 * Mantiene la estética militar y el blindaje de ACF.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php the_title(); ?> - La Vieja Escuela</title>
<?php wp_head(); ?>

<style>
    /* REUTILIZAMOS TU ZONA DE EXTERMINIO Y BASES */
    header:not(.custom-header), footer:not(.custom-footer), .wp-block-template-part, .wp-site-blocks > header, .wp-site-blocks > footer { display: none !important; }
    html, body { margin: 0 !important; padding: 0 !important; overflow-x: hidden; background-color: #000; color: #fff; font-family: sans-serif; }
    
    .fuente-militar { font-family: 'Impact', 'Arial Black', sans-serif !important; text-transform: uppercase !important; letter-spacing: 1px !important; }

    /* CONTENEDOR ESPECÍFICO DEL EVENTO */
    .single-event-container {
        max-width: 1000px;
        margin: 60px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: start;
    }

    .event-poster img {
        width: 100%;
        height: auto;
        border: 2px solid #333;
        border-bottom: 8px solid #ff0000;
        box-shadow: 0 0 30px rgba(255,0,0,0.1);
    }

    .event-info-box {
        background: #111;
        padding: 40px;
        border-left: 4px solid #ff0000;
    }

    .event-meta-label {
        color: #ff0000;
        font-weight: bold;
        font-size: 0.9rem;
        margin-top: 20px;
        display: block;
        text-transform: uppercase;
    }

    .event-meta-value {
        font-size: 1.4rem;
        margin-bottom: 20px;
        color: #fff;
    }

    .event-full-description {
        margin-top: 30px;
        line-height: 1.8;
        color: #ccc;
        font-size: 1.1rem;
        white-space: pre-line; /* Mantiene los saltos de línea del usuario */
    }

    .back-btn {
        display: inline-block;
        margin-top: 40px;
        color: #777;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }
    .back-btn:hover { color: #ff0000; }

    @media screen and (max-width: 768px) {
        .single-event-container { grid-template-columns: 1fr; margin-top: 30px; }
        .event-info-box { padding: 25px; }
    }
</style>
</head>
<body>

<header class="custom-header" style="background-color:#000000; padding:50px 40px 30px 40px;">
    <div style="display:flex; justify-content: space-between; align-items:center; width:100%;"> 
        <a href="/" class="logo-link">
            <img src="http://laviejaescuelagym.local/wp-content/uploads/2026/02/Logo.png" alt="Logo" style="height: 50px; width: auto;">
        </a>
        <nav class="menu-container" style="display: flex; gap: 20px;">
            <a href="/" class="nav-item fuente-militar" style="color:#fff; text-decoration:none;">La Vieja Escuela Gym</a>
            <a href="/tienda" class="nav-item fuente-militar" style="color:#fff; text-decoration:none;">Tienda LVE</a>
            <a href="/reservas" class="nav-item fuente-militar" style="color:#fff; text-decoration:none;">Reservas</a>
            <a href="/eventos" class="nav-item fuente-militar" style="color:#ff0000; text-decoration:none;">Eventos</a>
        </nav>
    </div>
</header>

<main>
    <main style="background:#000; padding-bottom: 50px;">
    <div style="width:100%; height:70vh; position:relative;">
        <?php the_post_thumbnail('full', ['style' => 'width:100%; height:100%; object-fit:cover; filter: grayscale(50%);']); ?>
        <div style="position:absolute; bottom:40px; left:40px;">
            <h1 class="fuente-militar" style="font-size: clamp(3rem, 8vw, 6rem); line-height:0.9;"><?php the_title(); ?></h1>
            <p class="fuente-militar" style="color:#ff0000; font-size:1.5rem;"><?php echo get_field('fecha_evento'); ?> // <?php echo get_field('lugar_evento'); ?></p>
        </div>
    </div>

    <div style="max-width:1200px; margin: 40px auto; padding: 0 20px;">
        <div class="fuente-militar" style="border-left: 4px solid #ff0000; padding-left:20px; margin-bottom:50px; color:#ccc;">
            <?php echo get_field('descripcion_evento'); ?>
        </div>

        <div class="galeria-blindada">
            <?php the_content(); ?>
        </div>
    </div>
</main>

<style>
    /* --- CSS ANTIAÉREO PARA LA GALERÍA (Pega esto en single-eventos.php) --- */

    /* 1. Contenedor principal: le damos aire y quitamos márgenes raros de WP */
    .galeria-blindada {
        margin-top: 50px;
        width: 100%;
    }

    /* 2. El bloque de galería de WP: lo forzamos a ser un GRID real y ancho */
    .galeria-blindada .wp-block-gallery {
        display: grid !important;
        /* Forzamos 3 columnas en escritorio. Cambia el '3' si quieres más/menos. */
        grid-template-columns: repeat(3, 1fr) !important; 
        gap: 15px !important; /* Espacio entre fotos */
        padding: 0 !important;
        margin: 0 !important;
    }

    /* 3. Cada elemento de la galería (figure) */
    .galeria-blindada .wp-block-gallery figure {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important; /* Que ocupe toda su columna */
        max-width: 100% !important;
    }

    /* 4. LA FOTO: Aquí está la clave del tamaño */
    .galeria-blindada .wp-block-gallery figure img {
        width: 100% !important; /* Ancho total de la columna */
        height: auto !important; /* Mantiene proporción */
        aspect-ratio: 1 / 1; /* OPCIONAL: Las hace cuadradas tipo Instagram. Quítalo si prefieres formato original. */
        object-fit: cover; /* Si son cuadradas, esto asegura que no se deformen */
        
        /* Estética militar */
        border: 2px solid #222;
        filter: contrast(1.1) grayscale(10%);
        transition: all 0.3s ease;
    }

    /* 5. Efecto Hover agresivo */
    .galeria-blindada .wp-block-gallery figure img:hover {
        border-color: #ff0000;
        transform: scale(1.03);
        filter: contrast(1.2) grayscale(0%);
        box-shadow: 0 0 20px rgba(255, 0, 0, 0.2);
    }

    /* 6. Responsive: en móviles, 1 o 2 columnas */
    @media screen and (max-width: 768px) {
        .galeria-blindada .wp-block-gallery {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }
    }
    @media screen and (max-width: 480px) {
        .galeria-blindada .wp-block-gallery {
            grid-template-columns: 1fr !important;
        }
    }
</style>
</main>

<footer class="custom-footer" style="background-color:#000000; color:#ffffff; padding:40px; border-top: 3px solid #ff0000; text-align:center;">
    <p class="fuente-militar" style="font-size: 0.8rem; color:#555;">
        © 2026 LA VIEJA ESCUELA GYM - DISEÑADO POR A.FIRVIDA
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>