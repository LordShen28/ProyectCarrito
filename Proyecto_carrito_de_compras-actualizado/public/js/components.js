// Componentes Globales (Header, Navbar, Footer)

// Base URL para el enrutamiento
const BASE_URL = '/Proyecto_carrito_de_compras-actualizado/public/';

// Construir la barra de navegación dinámicamente
function loadNavbar(currentPage) {
    const header = document.querySelector('.main-header');
    if (!header) return;

    fetch('/Proyecto_carrito_de_compras-actualizado/php/controllers/AuthController.php?action=status')
        .then(res => res.json())
        .then(data => {
            const isLoggedIn = data.logged_in;
            if (isLoggedIn) {
                document.body.classList.add('logged-in');
            }
            document.body.classList.add('auth-checked');

            let userLinks = '';
            let adminLink = '';
            if (isLoggedIn) {
                if (data.rol === 'admin') {
                    adminLink = `<a href="${BASE_URL}admin" class="${currentPage === 'admin' ? 'active' : ''}">Admin</a>`;
                }
                userLinks = `
                    <div class="nav-actions">
                        <span class="user-greeting">👋 Hola, ${data.user}</span>
                        <a href="#" id="logout-btn" class="logout-pill" style="font-size: 0.85rem; padding: 0.4rem 1rem; color: white;">Cerrar Sesión</a>
                    </div>
                `;
            } else {
                userLinks = `
                    <div class="nav-actions">
                        <a href="${BASE_URL}auth/login" class="login-btn" style="font-size: 0.85rem; padding: 0.4rem 1rem; color: white;">Iniciar Sesión</a>
                    </div>
                `;
            }

            header.innerHTML = `
                <nav class="navbar container">
                    <a href="${BASE_URL}home" class="logo">🛒 GuarosMarket</a>
                    <div class="nav-links">
                        <a href="${BASE_URL}home" class="${currentPage === 'home' ? 'active' : ''}">Inicio</a>
                        <a href="${BASE_URL}catalogo" class="${currentPage === 'catalogo' ? 'active' : ''}">Catálogo</a>
                        <a href="${BASE_URL}ofertas" class="${currentPage === 'ofertas' ? 'active' : ''}">Ofertas</a>
                        ${adminLink}
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        ${userLinks}
                        <div class="nav-actions">
                            <a href="${BASE_URL}carrito" class="cart-nav-btn ${currentPage === 'carrito' ? 'current-page' : ''}">
                                🛒 <span class="cart-badge" id="cart-badge" style="display:none">0</span>
                            </a>
                        </div>
                    </div>
                </nav>
            `;

            if (typeof updateCartBadge === 'function') {
                updateCartBadge();
            }

            if (isLoggedIn) {
                document.getElementById('logout-btn').addEventListener('click', (e) => {
                    e.preventDefault();
                    fetch('/Proyecto_carrito_de_compras-actualizado/php/controllers/AuthController.php?action=logout&ajax=true')
                        .then(() => window.location.href = `${BASE_URL}home`);
                });
            }
        });
        
    // Cargar estilos de la base de datos (Color primario, fondo, footer text)
    fetch('/Proyecto_carrito_de_compras-actualizado/php/controllers/AdminController.php?action=get_config')
        .then(res => res.json())
        .then(config => {
            if(config.primary_color) {
                document.documentElement.style.setProperty('--primary-color', config.primary_color);
            }
            if(config.bg_color) {
                document.documentElement.style.setProperty('--bg-color', config.bg_color);
            }
            if(config.footer_text) {
                window.globalFooterText = config.footer_text;
                const footers = document.querySelectorAll('.main-footer p');
                footers.forEach(p => p.innerHTML = '&copy; ' + new Date().getFullYear() + ' ' + config.footer_text);
            }
        });
}

function loadFooter() {
    const footer = document.querySelector('.main-footer');
    if (!footer) return;
    const text = window.globalFooterText || 'GuarosMarket - Todos los derechos reservados.';
    footer.innerHTML = `
        <div class="container footer-content">
            <p>&copy; ${new Date().getFullYear()} ${text}</p>
            <div class="footer-links">
                <a href="#">Términos</a>
                <a href="#">Privacidad</a>
                <a href="#">Contacto</a>
            </div>
        </div>
    `;
}
