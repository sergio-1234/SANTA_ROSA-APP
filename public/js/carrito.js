// santarosa/public/js/carrito.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Lógica para los botones del Spinner (+ y -)
    const btnMinusList = document.querySelectorAll('.btn-minus');
    const btnPlusList = document.querySelectorAll('.btn-plus');

    btnMinusList.forEach(btn => {
        btn.addEventListener('click', function() {
            const codigo = this.getAttribute('data-codigo');
            const input = document.getElementById('cantidad-' + codigo);
            if(input) {
                let valorActual = parseInt(input.value);
                if (valorActual > 1) {
                    input.value = valorActual - 1;
                }
            }
        });
    });

    btnPlusList.forEach(btn => {
        btn.addEventListener('click', function() {
            const codigo = this.getAttribute('data-codigo');
            const input = document.getElementById('cantidad-' + codigo);
            if(input) {
                const max = parseInt(input.getAttribute('max'));
                let valorActual = parseInt(input.value);
                if (valorActual < max) {
                    input.value = valorActual + 1;
                } else {
                    alert('No puedes exceder el stock disponible (' + max + ').');
                }
            }
        });
    });

    // Lógica para agregar al carrito mediante Fetch API
    const btnAgregarList = document.querySelectorAll('.btn-agregar');

    btnAgregarList.forEach(btn => {
        btn.addEventListener('click', function() {
            const codigo = this.getAttribute('data-codigo');
            const input = document.getElementById('cantidad-' + codigo);
            const cantidad = parseInt(input.value);
            const max = parseInt(input.getAttribute('max'));

            if (isNaN(cantidad) || cantidad <= 0) {
                alert('Por favor, ingresa una cantidad válida.');
                return;
            }
            if (cantidad > max) {
                alert('La cantidad supera el stock disponible.');
                return;
            }

            const btnOriginalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
            this.disabled = true;

            fetch('index.php?c=Carrito&a=agregar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    codigo_interno: codigo,
                    cantidad: cantidad
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('contador-carrito').innerText = data.total_items;
                    this.innerHTML = '<i class="fas fa-check"></i> ¡Agregado!';
                    this.classList.replace('btn-primary', 'btn-success');
                    
                    setTimeout(() => {
                        this.innerHTML = btnOriginalText;
                        this.classList.replace('btn-success', 'btn-primary');
                        this.disabled = false;
                    }, 2000);
                } else {
                    alert('Error: ' + data.message);
                    this.innerHTML = btnOriginalText;
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un problema al procesar la solicitud.');
                this.innerHTML = btnOriginalText;
                this.disabled = false;
            });
        });
    });
    
    // --- NUEVA LÓGICA: Eliminar producto del carrito ---
    const btnEliminarList = document.querySelectorAll('.btn-eliminar');
    
    btnEliminarList.forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('¿Está seguro de que desea quitar este producto del carrito?')) {
                const codigo = this.getAttribute('data-codigo');
                
                // Deshabilitar botón durante la petición
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                fetch('index.php?c=Carrito&a=eliminar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ codigo_interno: codigo })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Recargar la página para recalcular los totales e impuestos correctamente
                        window.location.reload();
                    } else {
                        alert('Error: ' + data.message);
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-trash-alt"></i>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al intentar eliminar el producto.');
                    this.disabled = false;
                    this.innerHTML = '<i class="fas fa-trash-alt"></i>';
                });
            }
        });
    });
});