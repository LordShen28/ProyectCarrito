/* =============================================
   components.js — Comparte navbar & footer
   ============================================= */

function loadNavbar(currentPage) {
    const header = document.querySelector('.main-header');
    if (!header) return;

    const pages = [
        { id: 'inicio', label: 'Inicio', href: 'index.html' },
        { id: 'catalogo', label: 'Catálogo', href: 'catalogo.html' },
        { id: 'ofertas', label: 'Ofertas', href: 'ofertas.html' }
        // El link de admin se añade dinámicamente si es administrador
    ];

    const loginStyle = currentPage === 'login' ? ' style="background: var(--primary-hover);"' : '';

    header.innerHTML = `
        <nav class="navbar">
            <h1 class="logo"><a href="index.html" style="text-decoration:none;color:inherit;">GuarosMarket</a></h1>
            <ul class="nav-links">
                ${pages.map(p =>
        `<li><a href="${p.href}"${p.id === currentPage ? ' class="current-page"' : ''}>${p.label}</a></li>`
    ).join('')}
            </ul>
            <section class="nav-actions">
                <a href="carrito.html" class="cart-nav-btn" id="cart-nav-btn" title="Ver carrito">
                    <span>🛒</span>
                    <span class="cart-badge" id="cart-badge" style="display:none;">0</span>
                </a>
                <div id="auth-container-nav">
                    <a href="login.html" class="login-btn" id="nav-login-btn"${loginStyle}>
                        <span class="login-icon">👤</span>
                        <span>Iniciar Sesión</span>
                    </a>
                </div>
            </section>
        </nav>
    `;

    // Function to check auth status and update DOM
    function checkStatus() {
        fetch('php/controllers/AuthController.php?action=status', { cache: 'no-store' })
            .then(res => res.json())
            .then(data => {
                document.body.classList.add('auth-checked');
                if (data.logged_in) {
                    document.body.classList.add('logged-in');
                    const authContainer = document.getElementById('auth-container-nav');
                    if (authContainer) {
                        authContainer.innerHTML = `
                            <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-color);">
                                <span style="font-weight: 600; font-size: 0.95rem;">👋 Hola, ${data.user}</span>
                                <a href="php/controllers/AuthController.php?action=logout" class="login-btn" style="background: #ef4444; border: none; padding: 0.5rem 1rem;">
                                    <span style="font-size: 0.9rem;">Cerrar Sesión</span>
                                </a>
                            </div>
                        `;
                    }
                    if (data.rol === 'admin') {
                        // Insertar pestaña admin
                        const navLinks = document.querySelector('.nav-links');
                        if (navLinks) {
                            const li = document.createElement('li');
                            li.innerHTML = `<a href="admin.html"${currentPage === 'admin' ? ' class="current-page"' : ''}>Admin</a>`;
                            navLinks.appendChild(li);
                        }
                    } else if (currentPage === 'admin') {
                        // Redirigir si no es admin e intenta entrar al panel
                        window.location.href = 'index.html';
                    }

                    if (typeof renderCart === 'function') renderCart();
                } else {
                    if (currentPage === 'admin') {
                        window.location.href = 'index.html';
                    }
                    if (typeof renderCart === 'function') renderCart();
                    
                    // Remove prices and replace with login links (for non-cart pages like catalog)
                    document.querySelectorAll('.price, .offer-price, .item-details p').forEach(el => {
                        const notice = document.createElement('a');
                        notice.href = 'login.html';
                        notice.className = 'login-to-view';
                        notice.textContent = '🔒 Ver precio';
                        el.parentNode.insertBefore(notice, el);
                        el.remove();
                    });
                    
                    // Remove total from cart if not handled by renderCart
                    const totalRow = document.querySelector('.total-row');
                    if (totalRow && typeof renderCart !== 'function') {
                        totalRow.innerHTML = 'Total <span>--</span>';
                    }

                    // Change add to cart buttons
                    document.querySelectorAll('.add-btn, .offer-btn, #checkout-btn').forEach(btn => {
                        btn.textContent = btn.id === 'checkout-btn' ? '🔒 Iniciar sesión para pagar' : '🔒 Iniciar sesión';
                        if (btn.dataset.id) delete btn.dataset.id;
                        
                        const newBtn = btn.cloneNode(true);
                        newBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            window.location.href = 'login.html';
                        });
                        btn.parentNode.replaceChild(newBtn, btn);
                    });
                }
            })
            .catch(e => {
                document.body.classList.add('auth-checked');
                console.error('Error verificando sesión:', e);
            });
    }

    // Detect if page was reloaded (F5)
    const navEntries = performance.getEntriesByType("navigation");
    const isReload = navEntries.length > 0 && navEntries[0].type === "reload";

    if (isReload) {
        // Log out immediately without redirect, then check status
        fetch('php/controllers/AuthController.php?action=logout&ajax=true', { cache: 'no-store' })
            .then(() => checkStatus())
            .catch(() => checkStatus());
    } else {
        checkStatus();
    }
}

function loadFooter() {
    const footer = document.querySelector('.main-footer');
    if (!footer) return;
    
    // Cargar configuracion global
    fetch('php/controllers/AdminController.php?action=get_config', { cache: 'no-store' })
        .then(res => res.json())
        .then(config => {
            if (config.primary_color) {
                document.documentElement.style.setProperty('--primary-color', config.primary_color);
            }
            if (config.bg_color) {
                document.documentElement.style.setProperty('--bg-color', config.bg_color);
            }
            if (config.footer_text) {
                footer.innerHTML = `<p>${config.footer_text}</p>`;
            } else {
                footer.innerHTML = '<p>&copy; 2026 GuarosMarket. Todos los derechos reservados.</p>';
            }
        })
        .catch(e => {
            console.error('Error cargando configuración:', e);
            footer.innerHTML = '<p>&copy; 2026 GuarosMarket. Todos los derechos reservados.</p>';
        });
}
