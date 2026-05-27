        document.addEventListener('DOMContentLoaded', () => {
            // Cargar grafico
            fetch('../php/controllers/ReportesController.php?action=top5_mensual')
                .then(res => res.json())
                .then(data => {
                    const ctx = document.getElementById('topProductsChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.map(i => i.nombre),
                            datasets: [{ label: 'Ventas', data: data.map(i => i.total_vendido), backgroundColor: 'rgba(79, 70, 229, 0.6)' }]
                        }
                    });
                });

            // Cargar config y productos
            fetch('../php/controllers/AdminController.php?action=get_config')
                .then(res => res.json())
                .then(config => {
                    document.getElementById('primary_color').value = config.primary_color || '#6366f1';
                    document.getElementById('bg_color').value = config.bg_color || '#f8fafc';
                    document.getElementById('footer_text').value = config.footer_text || '';
                });
                
            fetch('../php/controllers/AdminController.php?action=get_products')
                .then(res => res.json())
                .then(products => {
                    const list = document.getElementById('product-list-admin');
                    products.forEach(p => {
                        list.innerHTML += `
                            <div class="product-item">
                                <input type="text" id="prod_name_${p.id}" value="${p.nombre}" title="Nombre del producto">
                                <input type="text" id="prod_img_${p.id}" value="${p.imagen}" title="URL de la imagen" style="flex: 1; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 4px;">
                                <button type="button" class="btn-save btn-small" onclick="updateProduct(${p.id})">Guardar</button>
                            </div>
                        `;
                    });
                });
        });

        document.getElementById('config-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('primary_color', document.getElementById('primary_color').value);
            formData.append('bg_color', document.getElementById('bg_color').value);
            formData.append('footer_text', document.getElementById('footer_text').value);

            fetch('../php/controllers/AdminController.php?action=update_config', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Guardado!',
                            text: 'Diseño guardado correctamente. Los cambios se reflejarán ahora.',
                            confirmButtonColor: '#6366f1'
                        }).then(() => {
                            location.reload();
                        });
                    }
                });
        });

        function updateProduct(id) {
            const nombre = document.getElementById(`prod_name_${id}`).value;
            const imagen = document.getElementById(`prod_img_${id}`).value;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('nombre', nombre);
            formData.append('imagen', imagen);
            fetch('../php/controllers/AdminController.php?action=update_product_name', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Actualizado!',
                            text: 'Producto actualizado con éxito.',
                            confirmButtonColor: '#22c55e',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Error al actualizar el producto.',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
        }
