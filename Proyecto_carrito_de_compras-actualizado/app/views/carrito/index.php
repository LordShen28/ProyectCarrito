    <main class="cart-section">
        <div class="section-header">
            <h2>🛒 Tu Carrito de Compras</h2>
            <p>Revisa tus productos seleccionados</p>
            <div style="margin-top: 0.5rem; font-size: 0.9rem; font-weight: 600; color: var(--text-muted);">
                <a href="<?php echo $base_url; ?>home" style="color: var(--primary-color); text-decoration: none;">Inicio</a> <span style="margin: 0 0.5rem">></span> Carrito
            </div>
        </div>

        <div class="cart-layout">
            <div class="cart-items" id="cart-items">
                <!-- Se llena con JS -->
            </div>
            
            <aside class="cart-totals">
                <h3>Resumen del Pedido</h3>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">$0</span>
                </div>
                <div class="summary-row">
                    <span>Envío</span>
                    <span>Gratis</span>
                </div>
                <div class="summary-row total-row">
                    <span>Total</span>
                    <span id="cart-total">$0</span>
                </div>
                <button class="checkout-btn" id="checkout-btn">Proceder al Pago</button>
            </aside>
        </div>
    </main>
