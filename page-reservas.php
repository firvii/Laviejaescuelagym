<?php
/**
 * PÁGINA: RESERVAS (SOLO APP)
 * MÉTODO: CÓDIGO MANUAL TOTAL (Sin get_header/get_footer para evitar duplicados y vacíos)
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas - La Vieja Escuela</title>
<?php wp_head(); ?>

<style>
    /* 1. ZONA DE LIMPIEZA (SOLO OCULTA LO DEL TEMA, NO LO NUESTRO) */
    .wp-block-template-part, 
    .wp-site-blocks > header, 
    .wp-site-blocks > footer { 
        display: none !important; 
    }

    /* 2. RESET Y BASES */
    html, body { margin: 0 !important; padding: 0 !important; overflow-x: hidden; background-color: #000; }
    .wp-site-blocks { margin-top: 0 !important; padding-top: 0 !important; }
    html { scroll-behavior: smooth; }

    /* 3. TIPOGRAFÍA MILITAR */
    .fuente-militar, .logo-text, .nav-item, .sub-item, 
    h1, h2, h3, h4, h5, h6, .footer-title, .app-title, .btn-app {
        font-family: 'Impact', 'Arial Black', sans-serif !important;
        text-transform: uppercase !important;
        letter-spacing: 1px !important;
    }

    /* 4. HEADER CSS */
    .logo-link { text-decoration: none !important; display: flex; align-items: center; z-index: 50; position: relative; }
    .menu-container { display: flex; gap: 20px; align-items: center; }
    #menu-toggle, .hamburger { display: none; } 
    .hamburger { z-index: 2000 !important; }

    .nav-item {
        font-size: 1.2rem !important; color: #ffffff !important; text-decoration: none !important;
        padding: 10px 15px !important; transition: color 0.2s ease !important; cursor: pointer; user-select: none;
    }
    .nav-item:hover { color: #ff0000 !important; text-shadow: 0 0 10px rgba(255, 0, 0, 0.8) !important; }

    /* Desplegable */
    .dropdown { position: relative; display: inline-block; cursor: pointer; }
    .dropdown-content {
        display: none; position: absolute; background-color: #000000;
        min-width: 160px; box-shadow: 0px 8px 16px 0px rgba(255,0,0,0.2);
        z-index: 9999; top: 100%; left: 0; border-top: 2px solid #ff0000;
    }
    .dropdown:hover .dropdown-content, .dropdown.open .dropdown-content { display: block; }
    .sub-item {
        color: white !important; padding: 12px 20px; text-decoration: none;
        display: block; font-size: 1rem !important; text-align: left;
    }
    .sub-item:hover { background-color: #1a1a1a; color: #ff0000 !important; }
    .arrow { display: inline-block; transition: transform 0.3s; }
    .dropdown.open .arrow { transform: rotate(180deg); }

    /* 5. CONTENIDO RESERVAS */
    .app-section {
        background-color: #fff;
        padding: 100px 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .app-icon { width: 100px; height: 100px; margin-bottom: 30px; color: #000; }
    .app-desc { font-size: 1.2rem; color: #333; max-width: 800px; margin: 0 auto 40px auto; line-height: 1.6; }

    .btn-app {
        background-color: #000; color: white; padding: 20px 50px;
        font-size: 1.5rem; text-decoration: none; text-transform: uppercase;
        border: 3px solid #000; transition: all 0.3s ease; display: inline-block;
    }
    .btn-app:hover {
        background-color: #ff0000; border-color: #ff0000; color: #fff;
        box-shadow: 0 10px 20px rgba(255,0,0,0.3); transform: translateY(-5px);
    }

    /* 6. FOOTER CSS */
    .footer-cols { display: flex; justify-content: space-between; align-items: flex-start; gap: 30px; width: 100%; max-width: 1400px; margin: 0 auto; }
    .footer-col { flex: 1; display: flex; flex-direction: column; align-items: center; min-width: 250px; }
    .sponsor-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; width: 100%; max-width: 300px; margin: 0 auto; }
    .sponsor-box { display: flex; align-items: center; justify-content: center; padding: 5px; }
    .sponsor-box img { width: 100% !important; max-width: 100px !important; height: auto !important; max-height: 60px !important; object-fit: contain !important; background: transparent !important; }
    .payment-icons img { height: 35px !important; width: auto !important; object-fit: contain !important; margin: 0 5px; }
    .social-icon-svg { width: 30px !important; height: 30px !important; color: white; transition: color 0.3s; }
    .social-icon-svg:hover { color: #ff0000; }

    /* Responsive */
    @media screen and (max-width: 768px) {
        header.wp-block-group { padding: 20px !important; }
        .hamburger { display: block; font-size: 2rem; color: white; cursor: pointer; z-index: 2000 !important; }
        
        .menu-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
            background-color: rgba(0, 0, 0, 0.98); flex-direction: column; 
            justify-content: center; align-items: center; gap: 30px; 
            transform: translateY(-100%); transition: transform 0.3s ease-in-out; 
            z-index: 1000;
        }
        #menu-toggle:checked ~ .menu-container { transform: translateY(0); }
        .nav-item { font-size: 2rem !important; }
        .dropdown { text-align: center; width: 100%; }
        .dropdown-content { position: relative; width: 100%; top: 0; box-shadow: none; border: none; }
        
        .footer-cols { flex-direction: column !important; gap: 40px !important; }
        .footer-col { width: 100% !important; text-align: center !important; }
        .sponsor-grid { width: 100%; max-width: 300px; margin: 0 auto; grid-template-columns: 1fr 1fr; }
        
        .app-title { font-size: 3rem !important; }
    }
</style>
</head>
<body>

<header class="wp-block-group alignfull has-black-background-color has-background" style="background-color:#000000;margin-top:0;margin-bottom:0;padding-top:50px;padding-right:40px;padding-bottom:30px;padding-left:40px">
    <div style="display:flex; justify-content: space-between; align-items:center; width:100%;"> 
        <a href="/" class="logo-link">
    <img src="https://laviejaescuelagym.com/wp-content/uploads/2026/02/Logo.png" alt="La Vieja Escuela Gym" style="height: 50px; width: auto; margin-left: 15px;">
</a>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">☰</label>
        <nav class="menu-container">
            <a href="/" class="nav-item">La Vieja Escuela Gym</a>
            <a href="/tienda" class="nav-item">Tienda LVE</a>
            <a href="/reservas" class="nav-item">Reservas</a>
            <a href="/eventos" class="nav-item">Eventos</a>
            
        </nav>
    </div>

<script>
    (function() {
        var url = "https://laviejaescuelagym.com/wp-content/uploads/2026/02/Logo.png?v=force";
        
        var link = document.createElement('link');
        link.rel = 'icon';
        link.type = 'image/png';
        link.href = url;
        document.head.appendChild(link);
        
        var apple = document.createElement('link');
        apple.rel = 'apple-touch-icon';
        apple.href = url;
        document.head.appendChild(apple);
        
        var meta = document.createElement('meta');
        meta.name = 'msapplication-TileImage';
        meta.content = url;
        document.head.appendChild(meta);
    })();
</script>

</header>

<main>

    <div style="position: relative; height: 50vh; width: 100%; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #000;">
    <!-- fondo negro fijo, imagen eliminada según petición -->
    <div style="position: relative; z-index: 1; text-align: center; padding: 0 20px;">
        <h1 class="app-title" style="font-size: clamp(3rem, 10vw, 8rem); color: white; margin: 0; line-height: 1; text-shadow: 0 0 20px rgba(0,0,0,0.8); font-style: italic; border-bottom: 5px solid #ff0000; padding-bottom: 10px; display: inline-block;">
            RESERVAS
        </h1>
    </div>
</div>

    <div class="app-section">
        
        <svg class="app-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z"/>
        </svg>

        <h2 style="font-size: 2.5rem; margin-bottom: 30px; color: #000;">GESTIONA TUS CLASES</h2>
        
        <p class="app-desc">
            En <strong>La Vieja Escuela</strong> no usamos formularios anticuados. Toda la gestión de reservas, horarios y pagos se realiza de forma cómoda y rápida a través de nuestra <strong>App Oficial</strong>.
            <br><br>
            Descárgala ahora para reservar tu plaza, consultar los horarios actualizados y gestionar tu perfil de socio.
        </p>

        <a href="https://laviejaescuela.wodbuster.com/" class="btn-app" target="_blank">
            ACCEDER A LA APP
        </a>

    </div>

</main>


    
    <style>
        /* CONTROL DE ICONOS GIGANTES */
        
        /* 1. Sponsors (Logos derecha) */
        .sponsor-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 columnas */
            gap: 15px;
            width: 100%;
            max-width: 300px; /* Ancho máximo del bloque entero */
            margin: 0 auto;
        }
        
        .sponsor-box {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
        }

        /* Forzamos tamaño pequeño en las imágenes de sponsors */
        .sponsor-box img {
            width: 100% !important; 
            max-width: 100px !important; /* TOPE DE ANCHURA */
            height: auto !important;
            max-height: 60px !important; /* TOPE DE ALTURA */
            object-fit: contain !important;
            background: transparent !important;
        }

        /* 2. Métodos de Pago (Iconos centro) */
        .payment-icons img {
            height: 35px !important; /* Altura fija */
            width: auto !important;
            object-fit: contain !important;
            margin: 0 5px;
        }

        /* 3. Redes Sociales (SVG) */
        .social-icon-svg {
            width: 30px !important;
            height: 30px !important;
            color: white;
            transition: color 0.3s;
        }
        .social-icon-svg:hover { color: #ff0000; }

        /* Estructura Columnas */
        .footer-cols {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .footer-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 250px;
        }

        /* Responsive Móvil */
        @media (max-width: 768px) {
            .footer-cols { flex-direction: column; align-items: center; }
            .footer-col { width: 100%; text-align: center; margin-bottom: 30px; }
            .sponsor-grid { max-width: 100%; justify-content: center; }
        }
    </style>

    <footer class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background" style="background-color:#000000;color:#ffffff;padding-top:30px;padding-right:40px;padding-bottom:40px;padding-left:40px; border-top: 3px solid #ff0000;">
    <div class="footer-cols" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; width: 100%;">
        <div class="footer-col-left" style="width: 30%; display: flex; flex-direction: column; align-items: center;">
            <h4>SOBRE NOSOTROS</h4>
            <p class="footer-text" style="text-align: center; font-size: 0.9rem; line-height: 1.4; color: #ccc; width: 80%; margin: 0 auto;">
                La Vieja Escuela es un centro deportivo y tienda online especializado en deportes de contacto, y más concretamente en Boxeo. Para cualquier duda ponte en contacto con nosotros, estaremos encantados de aclarártela.
            </p>
        </div>
        <div class="footer-col-center" style="width: 30%; display: flex; flex-direction: column; align-items: center;">
            <div style="margin-bottom: 25px; width: 100%; text-align: center;">
                <h4>POLÍTICAS</h4>
                <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.9rem;">
                    <li style="margin-bottom: 5px;"><a href="/legal/aviso-legal.html" style="color:#ccc; text-decoration:none;">Aviso Legal</a></li>
                    <li style="margin-bottom: 5px;"><a href="/legal/privacidad.html" style="color:#ccc; text-decoration:none;">Política de Privacidad</a></li>
                    <li style="margin-bottom: 5px;"><a href="/legal/cookies.html" style="color:#ccc; text-decoration:none;">Cookies</a></li>
                    <li style="margin-bottom: 5px;"><a href="/legal/condiciones.html" style="color:#ccc; text-decoration:none;">Términos y Condiciones</a></li>
                </ul>
            </div>
            <div style="text-align: center; margin-bottom: 25px;">
                <p style="font-size: 0.8rem; color: #777; margin-bottom: 10px; text-transform:uppercase; letter-spacing:1px;">Métodos de Pago</p>
                <div style="display: flex; gap: 15px; justify-content: center; align-items: center;">
                    <img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/verified-by-visa-logo-png-0.webp" alt="Visa" style="height: 40px; width: auto; object-fit: contain;">
                    <img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/visa-card-electron-logo-png-27.webp" alt="Mastercard" style="height: 70px; width: auto; object-fit: contain;">
                    <img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/mastercard_PNG16.webp" alt="Mastercard" style="height: 40px; width: auto; object-fit: contain;">
                    <img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/Maestro-Logo-1992-500x281-1.webp" alt="Paypal" style="height: 40px; width: auto; object-fit: contain;">
                </div>
            </div>
            <div style="text-align: center;">
                <p style="font-size: 0.8rem; color: #777; margin-bottom: 10px; text-transform:uppercase; letter-spacing:1px;">Síguenos</p>
                <div style="display: flex; gap: 20px; justify-content: center;">
                    <a href="https://www.instagram.com/la_vieja_escuela_gym?igsh=MWI5YmUyMDBmc243MA==" style="color:white; display:inline-block; transition: color 0.3s;" onmouseover="this.style.color='red'" onmouseout="this.style.color='white'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.36-.2 6.78-2.618 6.98-6.98.058-1.281.072-1.689.072-4.948 0-3.259-.014-3.667-.072-4.948-.2-4.36-2.618-6.78-6.98-6.98-1.281-.058-1.689-.072-4.948-.072zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/laviejaescuelagym" style="color:white; display:inline-block; transition: color 0.3s;" onmouseover="this.style.color='red'" onmouseout="this.style.color='white'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="sponsor-grid">
            <div class="sponsor-box"><img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/5627b8c0cc-foto-logo-def.png" alt="Sponsor 1"></div>
            <div class="sponsor-box"><img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/xunta-de-galicia-logo-png_seeklogo-477448-e1768695820868.webp" alt="Sponsor 2"></div>
            <div class="sponsor-box"><img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/logo-vector-deporte-galego.webp" alt="Sponsor 3"></div>
            <div class="sponsor-box"><img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/igape.png.webp" alt="Sponsor 4"></div>
            <div class="sponsor-box"><img src="https://laviejaescuelagym.com/wp-content/uploads/2026/01/75336418_2664933280195505_3653574648295063552_o.webp" alt="Sponsor 5"></div>
        </div>
    </div>
    <div class="wp-block-group" style="margin-top:30px; display:flex; flex-direction:column; align-items:center;">
        <p class="has-text-align-center has-small-font-size" style="color:#555; margin:0; font-size:0.8rem;">
            © 2026 LA VIEJA ESCUELA GYM - Todos los derechos reservados. | Diseñado por A.Firvida
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
