<footer id="contacto" class="container-fluid bg-black text-white py-5 mt-5 border-top border-secondary">
    <div class="container">
        <div class="row">
            <div class="col-md-5 mb-4">
                <h4 class="text-info fw-bold">HARDWARE</h4>
                <p class="text-secondary">Tu tienda para el armado de PCs.</p>
                <ul class="list-unstyled text-secondary">
                    <li><i class="bi bi-geo-alt me-2"></i>Dirección Ficticia 123</li>
                    <li><i class="bi bi-envelope me-2"></i>contacto@hardware.com</li>
                    <li><i class="bi bi-whatsapp me-2"></i>+54</li>
                </ul>
            </div>

            <div class="col-md-7">
                <h4 class="text-white mb-3">Envianos tu consulta</h4>
                <form action="enviar_consulta.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" name="nombre" class="form-control bg-dark text-white border-secondary" placeholder="Nombre" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="Email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="consulta" class="form-control bg-dark text-white border-secondary" rows="3" placeholder="¿En qué podemos ayudarte?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-info w-100 fw-bold">ENVIAR MENSAJE</button>
                </form>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center text-secondary mb-0">2026 - Mi Tienda de Hardware</p>
    </div>
</footer>

<div class="modal fade" id="modalCarrito" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-info fw-bold"><i class="bi bi-cart me-2"></i>Tu Carrito</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="lista-carrito">
                        </tbody>
                </table>
                <div class="d-flex justify-content-between mt-4 p-3 bg-black rounded">
                    <h4 class="mb-0">TOTAL:</h4>
                    <h4 class="mb-0 text-info">$<span id="total-carrito">0</span></h4>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-danger me-auto" onclick="limpiarCarrito()">
                    <i class="bi bi-trash"></i> Vaciar Carrito
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">SEGUIR COMPRANDO</button>
                <button type="button" class="btn btn-info fw-bold">FINALIZAR COMPRA</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>