let carrito = JSON.parse(localStorage.getItem('carrito-hardware')) || [];

document.addEventListener('DOMContentLoaded', () => {
    actualizarInterfaz();

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('agregar-carrito')) {
            const btn = e.target;
            
            const productoSeleccionado = {
                id: btn.dataset.id,
                nombre: btn.dataset.nombre,
                precio: parseFloat(btn.dataset.precio),
                cantidad: 1
            };
            
            agregarAlCarrito(productoSeleccionado);
            
            const textoOriginal = btn.innerText;
            btn.innerText = '¡AGREGADO!';
            btn.classList.replace('btn-info', 'btn-success');
            btn.disabled = true;

            setTimeout(() => {
                const botonHeader = document.querySelector('[data-bs-target="#modalCarrito"]');
                if (botonHeader) {
                    botonHeader.click();
                }
            }, 300);

            setTimeout(() => {
                btn.innerText = textoOriginal;
                btn.classList.replace('btn-success', 'btn-info');
                btn.disabled = false;
            }, 1000);
        }
    });
});

function agregarAlCarrito(producto) {
    const existe = carrito.find(p => p.id === producto.id);
    if (existe) {
        existe.cantidad++;
    } else {
        carrito.push(producto);
    }
    actualizarInterfaz();
}

function actualizarInterfaz() {
    localStorage.setItem('carrito-hardware', JSON.stringify(carrito));

    const contadorBadge = document.getElementById('carrito-count');
    const totalItems = carrito.reduce((acc, p) => acc + p.cantidad, 0);
    if (contadorBadge) contadorBadge.innerText = totalItems;

    dibujarCarrito();
}

function dibujarCarrito() {
    const contenedor = document.getElementById('lista-carrito');
    const totalElemento = document.getElementById('total-carrito');
    if (!contenedor) return;

    contenedor.innerHTML = '';
    let totalGeneral = 0;

    carrito.forEach(p => {
        const subtotal = p.precio * p.cantidad;
        totalGeneral += subtotal;

        contenedor.innerHTML += `
            <tr>
                <td>${p.nombre}</td>
                <td class="text-center">
                    <div class="btn-group border border-secondary rounded">
                        <button class="btn btn-sm btn-dark text-white px-2" onclick="modificarCantidad('${p.id}', -1)">-</button>
                        <span class="btn btn-sm btn-dark disabled text-white px-3">${p.cantidad}</span>
                        <button class="btn btn-sm btn-dark text-white px-2" onclick="modificarCantidad('${p.id}', 1)">+</button>
                    </div>
                </td>
                <td class="text-end fw-bold">$${subtotal.toLocaleString('es-AR')}</td>
            </tr>
        `;
    });

    if (carrito.length === 0) {
        contenedor.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-secondary">Tu carrito está vacío</td></tr>';
    }

    if (totalElemento) totalElemento.innerText = totalGeneral.toLocaleString('es-AR');
}

window.modificarCantidad = function(id, cambio) {
    const producto = carrito.find(p => p.id === id);
    if (producto) {
        producto.cantidad += cambio;
        if (producto.cantidad <= 0) {
            carrito = carrito.filter(p => p.id !== id);
        }
    }
    actualizarInterfaz();
};

window.limpiarCarrito = function() {
    if (confirm('¿Estás seguro de que quieres vaciar todo el carrito?')) {
        carrito = [];
        actualizarInterfaz();
    }
};