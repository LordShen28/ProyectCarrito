// Ejecutar cuando el HTML haya cargado completamente
document.addEventListener('DOMContentLoaded', () => {
    // Pedir los productos al controlador PHP
    fetch('/Proyecto_carrito_de_compras-actualizado/php/controllers/ProductController.php')
        .then(res => res.json())
        .then(products => {
            // Separar productos normales de las ofertas
            const normalProducts = products.filter(p => p.identificador !== 'headphones-pro' && p.identificador !== 'smartband');
            const offerProducts = products.filter(p => p.identificador === 'headphones-pro' || p.identificador === 'smartband');

            // Renderizar los 3 primeros productos en el Inicio
            const gridInicio = document.getElementById('grid-inicio');
            if (gridInicio) {
                renderProducts(gridInicio, normalProducts.slice(0, 3), false);
            }

            // Renderizar todos los productos normales en el Catálogo
            const gridCatalogo = document.getElementById('grid-catalogo');
            if (gridCatalogo) {
                renderProducts(gridCatalogo, normalProducts, false);
            }

            // Renderizar las ofertas en la página de Ofertas
            const gridOfertas = document.getElementById('grid-ofertas');
            if (gridOfertas) {
                renderProducts(gridOfertas, offerProducts, true);
            }
            
            // Renderizar ofertas en la sección inferior del Inicio
            const gridOfertasIndex = document.getElementById('grid-ofertas-index');
            if (gridOfertasIndex) {
                renderProducts(gridOfertasIndex, offerProducts, true);
            }
        });
});

// Función para dibujar las tarjetas de los productos en el HTML
function renderProducts(container, products, isOffer) {
    container.innerHTML = '';
    const BASE_URL = '/Proyecto_carrito_de_compras-actualizado/public/';
    products.forEach(p => {
        let priceHtml = `<p class="price">$${p.precio}</p>`;
        let extraBadge = '';
        let btnClass = 'add-btn';

        // Si es oferta, calcular descuento y cambiar estilos
        if (isOffer) {
            btnClass = 'add-btn offer-btn';
            const original = p.identificador === 'headphones-pro' ? 180 : 60;
            const discount = Math.round(((original - p.precio) / original) * 100);
            extraBadge = `<mark class="discount-badge">-${discount}%</mark>`;
            priceHtml = `
                <article class="price-offer">
                    <span class="original-price">$${original}</span>
                    <span class="offer-price">$${p.precio}</span>
                </article>
            `;
        }

        // Construir y agregar el bloque HTML del producto
        container.innerHTML += `
            <figure class="${isOffer ? 'offer-card' : 'product-card'}" id="product-${p.identificador}">
                ${extraBadge}
                <img src="${p.imagen}" alt="${p.nombre}">
                <figcaption class="product-info">
                    <h3>${p.nombre}</h3>
                    ${priceHtml}
                    <button class="${btnClass}" data-id="${p.identificador}" data-name="${p.nombre}" data-price="${p.precio}" data-img="${p.imagen}">Añadir al carrito</button>
                </figcaption>
            </figure>
        `;
    });
    
    // Reconectar los nuevos botones generados con la función del carrito
    if (typeof initAddToCartButtons === 'function') {
        initAddToCartButtons();
    }
    
    // Si el usuario no ha iniciado sesión, ocultar el precio y bloquear el botón
    if (document.body.classList.contains('auth-checked') && !document.body.classList.contains('logged-in')) {
        container.querySelectorAll('.price, .offer-price').forEach(el => {
            const notice = document.createElement('a');
            notice.href = BASE_URL + 'auth/login';
            notice.className = 'login-to-view';
            notice.textContent = '🔒 Ver precio';
            el.parentNode.insertBefore(notice, el);
            el.remove();
        });
        container.querySelectorAll('.add-btn, .offer-btn').forEach(btn => {
            btn.textContent = '🔒 Iniciar sesión';
            if (btn.dataset.id) delete btn.dataset.id;
            const newBtn = btn.cloneNode(true);
            newBtn.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = BASE_URL + 'auth/login';
            });
            btn.parentNode.replaceChild(newBtn, btn);
        });
    }
}
