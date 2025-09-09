
       <div class="order-form-section">
            <h2 class="section-title">¡Haz tu pedido!</h2>
            <form action="procesar_pedido.php" method="POST" class="order-form">
                <label for="sabor">Sabor de helado:</label>
                <input type="text" id="sabor" name="sabor" required>

                <label for="cantidad">Cantidad (en cuartos):</label>
                <input type="number" id="cantidad" name="cantidad" required>

                <label for="direccion">Dirección de entrega:</label>
                <input type="text" id="direccion" name="direccion" required>

                <button type="submit" class="branch-button">Enviar Pedido</button>
            </form>
        </div