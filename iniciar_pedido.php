<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido | CR Helados</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <header class="header-container">
        <div class="logo-slogan-container">
            <div class="logo-container">
                <img src="logo.png" alt="Logo de CR Helados" class="logo">
            </div>
            <p class="slogan-text">Artesanales por tradición, inolvidables por su sabor</p>
        </div>
        <nav class="nav-container">
            <button class="nav-button" onclick="window.location.href='index.html'">inicio</button>
            <button class="nav-button" onclick="window.location.href='ofertas.html'">ofertas</button>
            <button class="nav-button" onclick="window.location.href='https://www.google.com/maps/search/?api=1&query=heladerias+cr+en+buenos+aires'">sucursales</button>
            <button class="nav-button" onclick="window.location.href='carrito.html'">carrito</button>
        </nav>
    </header>

    <div class="order-form-section">
        <h2 class="section-title">¡Haz tu pedido!</h2>
        <form id="order-form" class="order-form">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="cantidad">Cantidad (determina N° de gustos):</label>
            <select id="cantidad" name="cantidad" required>
                <option value="">Seleccione una opción</option>
                <option value="3">1 cuarto (hasta 3 gustos)</option>
                <option value="4">Medio kilo (hasta 4 gustos)</option>
                <option value="5">1 kilo (hasta 5 gustos)</option>
            </select>
            
            <div id="sabores-selector-container"></div>

            <label for="metodo_pago">Método de pago:</label>
            <select id="metodo_pago" name="metodo_pago" required>
                <option value="">Seleccione una opción</option>
                <option value="efectivo">Efectivo</option>
                <option value="tarjeta">Tarjeta (crédito/débito)</option>
                <option value="mercado_pago">Mercado Pago</option>
            </select>

            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required>

            <label for="tipo_entrega">Tipo de entrega:</label>
            <select id="tipo_entrega" name="tipo_entrega" required>
                <option value="">Seleccione una opción</option>
                <option value="delivery">Delivery</option>
                <option value="take_away">Take Away (Retiro en local)</option>
            </select>
            
            <div id="direccion-container" style="display: none;">
                <label for="direccion">Dirección de entrega:</label>
                <input type="text" id="direccion" name="direccion">
            </div>

            <button type="submit" class="branch-button">Añadir al Carrito</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- CÓDIGO RESTAURADO PARA ELEGIR GUSTOS ---
            const cantidadSelect = document.getElementById('cantidad');
            const saboresSelectorContainer = document.getElementById('sabores-selector-container');
            const saboresDisponibles = [
                "Amarena", "Biznike", "Chocolate", "Chocolate Bariloche", "Chocolate Blanco",
                "Chocolate con Almendras", "Chocolate con Pasas", "Chocolate Nevado", "Chocolate Suizo",
                "Coco con dulce de leche", "Crema Americana", "Crema CR", "Crema de Almendras",
                "Crema de Café", "Crema del Cielo", "Crema Mantecol", "Crema Oreo", "Crema Rusa",
                "Crema Vainilla", "Crocante Dulce de Leche", "Super Dulce de Leche",
                "Dulce de Leche con Nuez", "Dulce de Leche Granizado", "Ferrero Rocher", "Flan",
                "Granizado", "Maracuyá", "Marroc", "Mascarpone", "Menta Granizada", "Sambayón",
                "Sambayón con cereza", "Selva Negra", "Tiramisú", "Ananá", "Ananá a la Crema",
                "Banana a la Crema", "Banana con D. de Leche", "Bananita Dolca", "Cereza a la Crema",
                "Coco a la Crema", "Durazno", "Durazno al Mousse", "Frambuesa", "Frutilla",
                "Frutilla a la Crema", "Frutilla a la Reina", "Frutos del Bosque", "Higo a la Crema",
                "Kinoto al Whisky", "Kiwi", "Lemón Pie con Frutilla", "Limón", "Limón al Mousse",
                "Limón Granizado", "Manzana", "Melón", "Naranja", "Pomelo"
            ];

            cantidadSelect.addEventListener('change', function() {
                saboresSelectorContainer.innerHTML = '';
                const numSabores = parseInt(this.value);

                if (numSabores > 0) {
                    for (let i = 1; i <= numSabores; i++) {
                        const saborItem = document.createElement('div');
                        saborItem.classList.add('sabor-item');

                        const saborSelect = document.createElement('select');
                        saborSelect.setAttribute('name', `sabor${i}`);
                        saborSelect.setAttribute('id', `sabor${i}`);
                        saborSelect.setAttribute('required', 'true');
                        saborSelect.classList.add('sabor-select');

                        const defaultOption = document.createElement('option');
                        defaultOption.setAttribute('value', '');
                        defaultOption.setAttribute('disabled', 'true');
                        defaultOption.setAttribute('selected', 'true');
                        defaultOption.textContent = `Gusto ${i}`;
                        saborSelect.appendChild(defaultOption);

                        saboresDisponibles.forEach(sabor => {
                            const option = document.createElement('option');
                            option.setAttribute('value', sabor);
                            option.textContent = sabor;
                            saborSelect.appendChild(option);
                        });
                        
                        saborItem.appendChild(saborSelect);
                        saboresSelectorContainer.appendChild(saborItem);
                    }
                }
            });
            
            // --- Lógica para mostrar/ocultar el campo de dirección (sin cambios) ---
            const tipoEntregaSelect = document.getElementById('tipo_entrega');
            const direccionContainer = document.getElementById('direccion-container');
            const direccionInput = document.getElementById('direccion');

            tipoEntregaSelect.addEventListener('change', function() {
                if (this.value === 'delivery') {
                    direccionContainer.style.display = 'block';
                    direccionInput.setAttribute('required', 'true');
                } else {
                    direccionContainer.style.display = 'none';
                    direccionInput.removeAttribute('required');
                }
            });
            
            // --- Lógica para añadir al carrito (sin cambios) ---
            const orderForm = document.getElementById('order-form');
            orderForm.addEventListener('submit', function(event) {
                event.preventDefault();

                const formData = new FormData(orderForm);
                const orderData = {
                    nombre: formData.get('nombre'),
                    cantidad: formData.get('cantidad'),
                    sabores: [],
                    metodo_pago: formData.get('metodo_pago'),
                    telefono: formData.get('telefono'),
                    tipo_entrega: formData.get('tipo_entrega'),
                    direccion: formData.get('direccion') || null,
                };

                const numSabores = parseInt(orderData.cantidad);
                for (let i = 1; i <= numSabores; i++) {
                    orderData.sabores.push(formData.get(`sabor${i}`));
                }

                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                cart.push(orderData);
                localStorage.setItem('cart', JSON.stringify(cart));

                window.location.href = 'carrito.html';
            });
        });
    </script>
</body>
</html>