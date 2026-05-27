    <main class="login-section">
        <!-- Login Card -->
        <div class="login-card" id="login-box">
            <div class="login-header">
                <div class="login-avatar">👤</div>
                <h2>Iniciar Sesión</h2>
                <p>Bienvenido de nuevo a GuarosMarket</p>
            </div>
            
            <form class="login-form" id="login-form" action="<?php echo $base_url; ?>../php/controllers/AuthController.php?action=login" method="POST">
                <div class="form-group">
                    <label for="login-email">Correo Electrónico</label>
                    <input type="email" id="login-email" name="email" placeholder="tu@correo.com" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Contraseña</label>
                    <input type="password" id="login-password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-submit-btn">Entrar</button>
            </form>
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.95rem;">
                ¿No tienes cuenta? <a href="#" id="show-register" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Regístrate aquí</a>
            </p>
        </div>

        <!-- Register Card -->
        <div class="login-card" id="register-box" style="display: none;">
            <div class="login-header">
                <div class="login-avatar">✨</div>
                <h2>Crear Cuenta</h2>
                <p>Únete a GuarosMarket hoy</p>
            </div>
            
            <form class="login-form" id="register-form" action="<?php echo $base_url; ?>../php/controllers/AuthController.php?action=register" method="POST">
                <div class="form-group">
                    <label for="reg-fullname">Nombre Completo</label>
                    <input type="text" id="reg-fullname" name="fullname" placeholder="Ej. Juan Pérez" required>
                </div>
                <div class="form-group">
                    <label for="reg-email">Correo Electrónico</label>
                    <input type="email" id="reg-email" name="email" placeholder="tu@correo.com" required>
                </div>
                <div class="form-group">
                    <label for="reg-password">Contraseña</label>
                    <input type="password" id="reg-password" name="password" placeholder="Mínimo 6 caracteres" required>
                </div>
                <button type="submit" class="login-submit-btn">Registrarse</button>
            </form>
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.95rem;">
                ¿Ya tienes cuenta? <a href="#" id="show-login" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Inicia sesión</a>
            </p>
        </div>
    </main>
    <script>
        document.getElementById('show-register')?.addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('login-box').style.display = 'none';
            document.getElementById('register-box').style.display = 'block';
        });
        document.getElementById('show-login')?.addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('register-box').style.display = 'none';
            document.getElementById('login-box').style.display = 'block';
        });
    </script>
