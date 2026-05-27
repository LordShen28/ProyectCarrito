/* ========
   carrito.js
   ======== */

// Obtiene el carrito almacenado en el navegador (LocalStorage)
function getCart() {
    return JSON.parse(localStorage.getItem('guaros_cart') || '[]');
}

// Guarda el carrito actualizado en el navegador
function saveCart(cart) {
    localStorage.setItem('guaros_cart', JSON.stringify(cart));
}

// Calcula la cantidad total de artículos en el carrito
function getCartCount() {
    return getCart().reduce((total, item) => total + item.qty, 0);
}

// Actualiza el número rojo (badge) del icono del carrito en el menú
function updateCartBadge() {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    const count = getCartCount();
    if (count > 0) {
        badge.textContent = count;
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
    }
}

// Añade un nuevo producto al carrito o incrementa su cantidad si ya existe
function addToCart(product) {
    const cart = getCart();
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
        existing.qty++;
    } else {
        product.qty = 1;
        cart.push(product);
    }
    saveCart(cart);
    updateCartBadge();
    showToast(product.name + ' añadido al carrito');
}

// Muestra una pequeña notificación flotante (toast) cuando se añade un producto
function showToast(message) {
    let toast = document.getElementById('toast');
    if (!toast) {
        toast = document.createElement('aside');
        toast.className = 'toast';
        toast.id = 'toast';
        toast.setAttribute('aria-live', 'polite');
        toast.innerHTML = '<span></span>';
        document.body.appendChild(toast);
    }
    toast.querySelector('span').textContent = '✓ ' + message;
    toast.classList.add('toast-show');
    setTimeout(() => toast.classList.remove('toast-show'), 2500);
}

// Asigna el evento click a todos los botones "Añadir al carrito" de la página
function initAddToCartButtons() {
    document.querySelectorAll('.add-btn[data-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            addToCart({
                id: btn.dataset.id,
                name: btn.dataset.name,
                price: parseInt(btn.dataset.price),
                img: btn.dataset.img
            });
        });
    });
}
