document.addEventListener('DOMContentLoaded', () => {
    renderCart();

    document.getElementById('checkout-btn')?.addEventListener('click', () => {
        const cart = getCart();
        if (cart.length === 0) {
            Swal.fire({ icon: 'info', title: 'Oops...', text: 'Tu carrito está vacío.' });
            return;
        }
        fetch('/Proyecto_carrito_de_compras-actualizado/php/controllers/AuthController.php?action=status')
            .then(res => res.json())
            .then(data => {
                if (data.logged_in) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Pago exitoso!',
                        text: 'Gracias por tu compra. Tu pedido está siendo procesado.',
                        confirmButtonColor: '#6366f1'
                    }).then(() => {
                        localStorage.removeItem('guaros_cart');
                        renderCart();
                        updateCartBadge();
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Inicia sesión',
                        text: 'Debes iniciar sesión para proceder al pago.',
                        confirmButtonColor: '#6366f1'
                    }).then(() => {
                        window.location.href = '/Proyecto_carrito_de_compras-actualizado/public/auth/login';
                    });
                }
            });
    });
});

function renderCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    const subtotalEl = document.getElementById('cart-subtotal');
    const totalEl = document.getElementById('cart-total');
    const cart = getCart();

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p style="text-align:center; color: var(--text-muted); padding: 3rem; background: var(--card-bg); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">Tu carrito está vacío.</p>';
        if(subtotalEl) subtotalEl.textContent = '$0';
        if(totalEl) totalEl.textContent = '$0';
        return;
    }

    let html = '';
    let subtotal = 0;

    cart.forEach((item, index) => {
        subtotal += item.price * item.qty;
        // Se asume que item.img viene del dataset del botón añadir o se provee un placeholder
        const imgSrc = item.img || 'https://via.placeholder.com/150';
        
        html += `
            <div class="cart-item">
                <img src="${imgSrc}" alt="${item.name}">
                <div class="item-details">
                    <h4>${item.name}</h4>
                    <p>$${item.price}</p>
                </div>
                <div class="item-actions">
                    <button class="qty-btn" onclick="changeCartItemQty(${index}, -1)">-</button>
                    <span>${item.qty}</span>
                    <button class="qty-btn" onclick="changeCartItemQty(${index}, 1)">+</button>
                    <button class="qty-btn" style="background:transparent; box-shadow:none; color:var(--text-muted); margin-left: 0.5rem; font-weight: normal; font-size: 1.1rem;" onclick="removeCartItem(${index})">✕</button>
                </div>
            </div>
        `;
    });

    if(cartItemsContainer) cartItemsContainer.innerHTML = html;
    if(subtotalEl) subtotalEl.textContent = '$' + subtotal;
    if(totalEl) totalEl.textContent = '$' + subtotal;
}

window.changeCartItemQty = function(index, delta) {
    const cart = getCart();
    if (cart[index]) {
        cart[index].qty += delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        saveCart(cart);
        renderCart();
        updateCartBadge();
    }
};

window.removeCartItem = function(index) {
    const cart = getCart();
    if (cart[index]) {
        cart.splice(index, 1);
        saveCart(cart);
        renderCart();
        updateCartBadge();
    }
};
