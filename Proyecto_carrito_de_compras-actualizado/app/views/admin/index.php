    <main class="admin-container">
        <header class="admin-header">
            <div>
                <h2>Panel de Administración</h2>
                <p>Gestiona el diseño, inventario y visualiza reportes.</p>
            </div>
            <div class="reports-actions">
                <a href="<?php echo $base_url; ?>../php/controllers/ReportesController.php?action=pdf_inventario" target="_blank" class="report-btn">📄 Reporte PDF</a>
                <a href="<?php echo $base_url; ?>../php/controllers/ReportesController.php?action=excel_inventario" class="report-btn excel">📊 Reporte Excel</a>
            </div>
        </header>

        <section class="config-section">
            <h3>⚙️ Configuración Dinámica</h3>
            <form id="config-form" class="config-grid">
                <div>
                    <h4>Diseño Global</h4>
                    <div class="form-group" style="margin-top: 1rem;">
                        <label>Color Principal (Botones, Acentos)</label>
                        <input type="color" id="primary_color" name="primary_color">
                    </div>
                    <div class="form-group">
                        <label>Color de Fondo (Background)</label>
                        <input type="color" id="bg_color" name="bg_color">
                    </div>
                    <div class="form-group">
                        <label>Texto del Footer</label>
                        <input type="text" id="footer_text" name="footer_text">
                    </div>
                    <button type="submit" class="btn-save">Guardar Diseño</button>
                </div>
                <div>
                    <h4>Nombres de Productos</h4>
                    <div id="product-list-admin" class="product-list"></div>
                </div>
            </form>
        </section>

        <section class="chart-container">
            <h3>Top 5 Productos Más Vendidos (Mes en Curso)</h3>
            <canvas id="topProductsChart" height="100"></canvas>
        </section>
    </main>
