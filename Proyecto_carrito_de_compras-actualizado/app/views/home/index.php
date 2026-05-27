    <section class="hero-section">
        <div class="hero-image-wrapper">
            <img src="<?php echo $base_url; ?>img/hero-store.png" alt="Technology background" class="hero-bg-img">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title">Bienvenido a <strong>GuarosMarket</strong></h1>
            <p class="hero-description">Encuentra los mejores productos tecnológicos con los mejores precios del mercado.</p>
            <a href="<?php echo $base_url; ?>catalogo" class="hero-cta">Ver Catálogo</a>
        </div>
    </section>

    <main class="container">
        <header class="section-header">
            <h2>Productos Destacados</h2>
            <p>Nuestra selección exclusiva de tecnología</p>
        </header>
        <article class="product-grid" id="grid-inicio"></article>

        <footer class="section-cta">
            <a href="<?php echo $base_url; ?>catalogo" class="secondary-btn">Ver más productos</a>
        </footer>

        <header class="section-header" style="margin-top: 4rem;">
            <h2>🔥 Ofertas de la Semana</h2>
            <p>¡Aprovecha estos descuentos por tiempo limitado!</p>
        </header>
        <article class="offers-grid" id="grid-ofertas-index"></article>

        <footer class="section-cta">
            <a href="<?php echo $base_url; ?>ofertas" class="secondary-btn">Ver todas las ofertas</a>
        </footer>
    </main>
