// Manejo del Carrito de Compras en STRIKES JVJ

document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
});

// Obtener carrito desde localStorage
function getCart() {
    return JSON.parse(localStorage.getItem('strikes_cart')) || [];
}

// Guardar carrito
function saveCart(cart) {
    localStorage.setItem('strikes_cart', JSON.stringify(cart));
    updateCartBadge();
}

// Agregar producto al carrito
function addToCart(id, nombre, precio, imagen) {
    let cart = getCart();
    let index = cart.findIndex(item => item.id === id);

    if (index !== -1) {
        cart[index].cantidad += 1;
    } else {
        cart.push({ id, nombre, precio, imagen, cantidad: 1 });
    }

    saveCart(cart);
    alert('¡Producto agregado al carrito!');
}

// Actualizar la bolita con el número en el header
function updateCartBadge() {
    const badge = document.getElementById('cart-badge-count');
    if (badge) {
        let cart = getCart();
        let totalItems = cart.reduce((acc, item) => acc + item.cantidad, 0);
        badge.textContent = totalItems;
    }
}

// Eliminar un producto
function removeFromCart(id) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== id);
    saveCart(cart);
    renderCartPage();
}

// Cambiar cantidad
function changeQuantity(id, change) {
    let cart = getCart();
    let item = cart.find(i => i.id === id);
    if (item) {
        item.cantidad += change;
        if (item.cantidad <= 0) {
            removeFromCart(id);
            return;
        }
    }
    saveCart(cart);
    renderCartPage();
}

// Renderizar la vista de la página del carrito
function renderCartPage() {
    const container = document.getElementById('cart-items-container');
    const totalElement = document.getElementById('cart-total-price');
    let cart = getCart();

    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fa-solid fa-cart-flatbed fa-3x text-muted mb-3"></i>
                <p>Tu carrito está vacío.</p>
                <a href="index.php?controller=tienda&action=catalogo" class="btn btn-primary mt-2">Ir al Catálogo</a>
            </div>`;
        if (totalElement) totalElement.textContent = '$0';
        return;
    }

    let html = '';
    let total = 0;

    cart.forEach(item => {
        let subtotal = item.precio * item.cantidad;
        total += subtotal;
        html += `
            <div class="cart-item d-flex align-items-center justify-content-between p-3 mb-2 border rounded">
                <div class="d-flex align-items-center gap-3">
                    <img src="public/assets/img/${item.imagen}" alt="${item.nombre}" style="width: 60px; height: 60px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/60'">
                    <div>
                        <h5 class="m-0">${item.nombre}</h5>
                        <small class="text-muted">$${item.precio.toLocaleString()} c/u</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeQuantity(${item.id}, -1)">-</button>
                    <span>${item.cantidad}</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeQuantity(${item.id}, 1)">+</button>
                </div>
                <div>
                    <strong>$${subtotal.toLocaleString()}</strong>
                </div>
                <button class="btn btn-sm btn-danger" onclick="removeFromCart(${item.id})">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;
    });

    container.innerHTML = html;
    if (totalElement) totalElement.textContent = `$${total.toLocaleString()}`;
}