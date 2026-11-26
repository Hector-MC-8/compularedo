<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="COMPULAREDO: venta de equipos informáticos, accesorios y soporte técnico.">
  <title>COMPULAREDO | Tecnología y soporte técnico</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="#inicio"><span class="brand-mark">C</span><span>COMPULAREDO</span></a>
    <nav id="navLinks">
      <a class="active" href="#inicio">Inicio</a><a href="#productos">Productos</a>
      <a href="#servicios">Servicios técnicos</a><a href="#solicitud">Solicitar atención</a><a href="#nosotros">Nosotros</a>
    </nav>
    <div class="nav-actions">
      <button class="icon-btn" id="cartBtn" aria-label="Abrir carrito" title="Carrito">🛒<span id="cartCount">0</span></button>
      <a class="icon-btn admin-shortcut" href="#" id="adminLink" aria-label="Panel administrativo" title="Administración">♙</a>
      <button class="menu-btn" id="menuBtn" aria-label="Abrir menú">☰</button>
    </div>
  </div>
</header>

<main>
  <section class="hero" id="inicio">
    <div class="hero-circuit"></div>
    <div class="container hero-grid">
      <div class="hero-copy">
        <div class="eyebrow">TECNOLOGÍA · VENTA · SOPORTE TÉCNICO</div>
        <h1>La tecnología que necesitas, con el soporte que mereces.</h1>
        <p>Computadoras, laptops, periféricos y accesorios, además de mantenimiento y reparaciones para tus equipos.</p>
        <div class="hero-actions"><a class="btn" href="#productos">Ver catálogo <span>→</span></a><a class="btn outline" href="#solicitud">Solicitar servicio</a></div>
      </div>
      <div class="hero-visual">
        <div class="hero-ring"></div>
        <img class="hero-laptop" src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=1100&q=85" alt="Laptop moderna">
        <div class="hero-tag tag-one"><span>▣</span> Equipos informáticos</div>
        <div class="hero-tag tag-two"><span>⚒</span> Soporte técnico</div>
      </div>
    </div>
  </section>

  <div class="container feature-strip">
    <a class="feature" href="#productos"><span class="feature-icon">🛒</span><span><strong>Catálogo digital</strong><small>Encuentra lo que necesitas</small></span></a>
    <a class="feature" href="#servicios"><span class="feature-icon">⚙</span><span><strong>Servicio técnico</strong><small>Rápido y confiable</small></span></a>
    <a class="feature" href="#solicitud"><span class="feature-icon">🎧</span><span><strong>Contacto directo</strong><small>Estamos para ayudarte</small></span></a>
  </div>

  <section class="products-section" id="productos">
    <div class="container">
      <div class="section-title-row">
        <div><div class="eyebrow dark">NUESTRO CATÁLOGO</div><h2>Equipos y accesorios</h2></div>
        <div class="filters">
          <label class="search-box"><input id="searchInput" type="search" placeholder="Buscar productos..." aria-label="Buscar productos"><button aria-label="Buscar">⌕</button></label>
          <select id="categoryFilter" aria-label="Filtrar por categoría"><option value="Todos">Todas las categorías</option><option>Laptops</option><option>Computadoras</option><option>Periféricos</option><option>Accesorios</option></select>
        </div>
      </div>
      <p class="section-note">Explora nuestros equipos tecnológicos y encuentra una opción para tus actividades.</p>
      <div class="product-grid" id="productGrid"><p class="empty">Cargando productos...</p></div>
    </div>
  </section>

  <section class="services-section" id="servicios">
    <div class="container services-layout">
      <div class="services-content">
        <div class="eyebrow dark">SOPORTE ESPECIALIZADO</div>
        <h2>Servicios técnicos</h2><p class="services-lead">Mantén tus equipos en perfecto estado.</p>
        <div class="service-grid">
          <article class="service-card"><span>⚒</span><h3>Mantenimiento preventivo</h3></article>
          <article class="service-card"><span>🔧</span><h3>Mantenimiento correctivo y reparación</h3></article>
          <article class="service-card"><span>▣</span><h3>Instalación de sistemas</h3></article>
          <article class="service-card"><span>⌕</span><h3>Diagnóstico de fallas</h3></article>
          <article class="service-card"><span>▤</span><h3>Soporte para PC</h3></article>
          <article class="service-card"><span>▱</span><h3>Soporte para laptops</h3></article>
        </div>
      </div>
      <div class="technician-photo" role="img" aria-label="Técnico realizando mantenimiento de una computadora"></div>
    </div>
  </section>

  <section class="request-section" id="solicitud">
    <div class="container request-layout">
      <div class="request-promo">
        <div class="headset">🎧</div><h2>¿Necesitas ayuda?</h2>
        <p>Registra tu solicitud de soporte técnico y nos pondremos en contacto contigo lo antes posible.</p>
        <ul><li>Atención rápida</li><li>Soporte confiable</li><li>Soluciones efectivas</li></ul>
      </div>
      <form class="request-form" id="requestForm">
        <h3><span></span> Solicitar atención técnica</h3>
        <div class="form-grid">
          <div class="field"><input id="clientName" required maxlength="80" placeholder="Nombre completo" aria-label="Nombre completo"></div>
          <div class="field"><input id="clientPhone" required maxlength="20" placeholder="Teléfono" aria-label="Teléfono"></div>
          <div class="field"><select id="equipment" required aria-label="Equipo"><option value="">Equipo</option><option>Laptop</option><option>Computadora de escritorio</option><option>Otro equipo</option></select></div>
          <div class="field"><select id="serviceType" required aria-label="Servicio requerido"><option value="">Servicio requerido</option><option>Mantenimiento preventivo</option><option>Reparación / mantenimiento correctivo</option><option>Instalación de sistema operativo</option><option>Diagnóstico de fallas</option><option>Otro</option></select></div>
          <div class="field full"><textarea id="problem" required maxlength="700" placeholder="Descripción del problema..." aria-label="Descripción del problema"></textarea></div>
        </div>
        <button class="btn submit-btn" type="submit">➤ &nbsp; Enviar solicitud</button>
        <p class="form-feedback" id="requestFeedback" aria-live="polite">* Completa los campos para registrar tu solicitud.</p>
      </form>
    </div>
  </section>

  <section class="about-section" id="nosotros">
    <div class="container about">
      <div><div class="eyebrow dark">SOBRE COMPULAREDO</div><h2>Tu aliado en tecnología</h2><p>COMPULAREDO está orientado a la venta de equipos informáticos y accesorios tecnológicos, además de brindar servicios de soporte técnico. Queremos ofrecer una experiencia sencilla para consultar productos y solicitar atención.</p></div>
      <div class="about-points"><div>✓ Catálogo digital de productos</div><div>✓ Servicios técnicos para PC y laptop</div><div>✓ Registro de solicitudes desde la web</div></div>
    </div>
  </section>
</main>

<footer>
  <div class="container footer-main">
    <a class="brand" href="#inicio"><span class="brand-mark">C</span><span>COMPULAREDO</span></a>
    <p>Tu aliado en tecnología</p>
    <div class="socials"><a href="#nosotros" aria-label="Facebook">f</a><a href="#nosotros" aria-label="YouTube">▶</a><a href="#solicitud" aria-label="WhatsApp">◉</a></div>
    <small>© <span id="year"></span> COMPULAREDO. Todos los derechos reservados.</small>
  </div>
</footer>

<!-- Carrito de compras demostrativo -->
<div class="modal" id="cartModal" role="dialog" aria-modal="true" aria-label="Carrito de compras">
  <div class="modal-box cart-box"><div class="modal-head"><h2>Mi carrito</h2><button class="close" id="closeCart">✕</button></div>
    <div id="cartItems"></div><div class="cart-total"><span>Total referencial</span><strong id="cartTotal">S/ 0.00</strong></div>
    <button class="btn submit-btn" id="cartRequestBtn">Solicitar estos productos</button>
    <p class="note">El carrito es una herramienta de consulta. La compra y el pago se coordinan directamente con COMPULAREDO.</p>
  </div>
</div>

<div class="modal" id="adminModal" role="dialog" aria-modal="true" aria-label="Panel administrativo">
  <div class="modal-box"><div class="modal-head"><h2>Panel administrativo</h2><button class="close" id="closeAdmin">Cerrar ✕</button></div>
    <div id="adminLogin"><p>Ingresa tus credenciales de administrador.</p><div class="field"><label for="adminUser">Usuario</label><input id="adminUser" value="admin" autocomplete="username"></div><div class="field"><label for="adminPassword">Contraseña</label><input id="adminPassword" type="password" placeholder="Ingresa la contraseña" autocomplete="current-password"></div><button class="btn" id="loginBtn">Ingresar</button><p class="note">Usuario inicial: <b>admin</b>. Contraseña definida en la instalación.</p></div>
    <div id="adminPanel" hidden>
      <h3>Agregar producto</h3><form id="productForm" class="form-grid">
        <div class="field"><label for="pName">Nombre</label><input id="pName" required maxlength="70"></div>
        <div class="field"><label for="pCategory">Categoría</label><select id="pCategory"><option>Laptops</option><option>Computadoras</option><option>Periféricos</option><option>Accesorios</option></select></div>
        <div class="field"><label for="pPrice">Precio (S/)</label><input id="pPrice" type="number" min="0" step=".01" required></div>
        <div class="field"><label for="pStock">Disponibilidad / stock</label><input id="pStock" required placeholder="Disponible"></div>
        <div class="field full"><label for="pDescription">Descripción</label><input id="pDescription" required maxlength="150"></div>
        <button class="btn field full" type="submit">Guardar producto</button>
      </form>
      <h3>Productos registrados</h3><div style="overflow:auto"><table class="admin-list"><thead><tr><th>Producto</th><th>Precio</th><th>Acción</th></tr></thead><tbody id="adminProducts"></tbody></table></div>
      <h3>Solicitudes recibidas</h3><div id="adminRequests"></div>
      <button class="btn logout-btn" id="logoutBtn">Cerrar sesión</button>
    </div>
  </div>
</div>
<script src="js/app.js" defer></script>
</body>
</html>