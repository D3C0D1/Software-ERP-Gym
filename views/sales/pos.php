<?php include 'views/layouts/header.php'; ?>

<style>
    :root {
        --brand-red: #D6023A;
        --brand-red-dark: #b00230;
    }

    .pos-container {
        padding: 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .product-card {
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        background: white;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .product-img-container {
        height: 150px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f8f8;
    }

    .product-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info {
        padding: 15px;
        text-align: center;
        flex-grow: 1;
    }

    .product-title {
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 1rem;
        color: #333;
    }

    .product-price {
        font-weight: 600;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 12px;
    }

    .product-actions {
        display: flex;
        gap: 8px;
        padding: 0 15px 15px;
    }

    .qty-input {
        width: 60px;
        border: 1px solid #ddd;
        border-radius: 6px;
        text-align: center;
        font-weight: 600;
    }

    .btn-add {
        background-color: var(--brand-red);
        color: white;
        border: none;
        border-radius: 6px;
        padding: 6px 15px;
        font-weight: 600;
        flex-grow: 1;
        transition: background-color 0.2s;
    }

    .btn-add:hover {
        background-color: var(--brand-red-dark);
    }

    .cart-panel {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        padding: 25px;
        position: sticky;
        top: 20px;
    }

    .cart-title {
        font-weight: 800;
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #333;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .cart-item-info {
        flex-grow: 1;
    }

    .cart-item-name {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 2px;
    }

    .cart-item-price {
        font-size: 0.85rem;
        color: #888;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-cart-qty {
        width: 24px;
        height: 24px;
        border-radius: 4px;
        border: 1px solid #ddd;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
    }

    .btn-cart-qty:hover {
        background: #f8f8f8;
    }

    .cart-empty-msg {
        color: #999;
        font-size: 0.95rem;
    }

    .search-bar-container {
        max-width: 500px;
        margin: 0 auto 40px;
        position: relative;
    }

    .search-bar {
        width: 100%;
        border-radius: 50px;
        padding: 12px 25px 12px 45px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    .section-title {
        text-align: center;
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 30px;
        color: #333;
    }

    .floating-cart {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        cursor: pointer;
    }

    .cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #6c757d;
        color: white;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    /* Toggle Switch */
    .switch-container {
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .switch-label {
        font-weight: 700;
        color: #198754;
    }

    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
</style>

<div class="pos-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php?action=dashboard" class="btn btn-sm btn-outline-secondary rounded-2 px-3">
            <i class="fas fa-arrow-left me-1"></i> Volver al Dashboard
        </a>
        <div class="switch-container">
            <span class="switch-label" id="cajaStatusLabel">Caja Abierta</span>
            <div class="form-check form-switch fs-4">
                <input class="form-check-input" type="checkbox" role="switch" id="cajaToggle" checked>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Products Column (65%) -->
        <div class="col-lg-8">
            <div class="search-bar-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-bar" id="productSearch" placeholder="Buscar combos y productos...">
            </div>

            <h2 class="section-title">Nuestros Combos</h2>

            <div class="product-grid" id="productGrid">
                <!-- Products will be loaded here via JS -->
            </div>

            <div id="noProductsMsg" class="text-center mt-5 d-none">
                <p class="text-secondary">No hay productos disponibles en este momento.</p>
            </div>
        </div>

        <!-- Cart Column (35%) -->
        <div class="col-lg-4">
            <div class="cart-panel">
                <h3 class="cart-title">Carrito de Compras</h3>
                <div id="cartItemsContainer">
                    <p class="cart-empty-msg">El carrito está vacío.</p>
                </div>

                <div id="cartTotalArea" class="mt-4 pt-3 border-top d-none">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-secondary">Total:</span>
                        <span class="fw-bold fs-4 text-dark" id="cartTotalDisplay">$ 0</span>
                    </div>
                    <button class="btn btn-danger w-100 py-3 rounded-3 fw-bold fs-5"
                        style="background-color: var(--brand-red);">PROCEDER AL PAGO</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="floating-cart">
    <i class="fas fa-shopping-cart fs-5 text-dark"></i>
    <span class="cart-badge" id="cartBadgeCount">0</span>
</div>

<script>
    const products = [
        { id: 1, name: 'Aguardiente Botella', price: 35000, image: 'public/uploads/products/aguardiente.png' },
        { id: 2, name: 'Ajiaco Bogotano', price: 22000, image: 'public/uploads/products/ajiaco.png' },
        { id: 3, name: 'Bandeja Paisa', price: 28000, image: 'public/uploads/products/bandeja.png' },
        { id: 4, name: 'Cerveza Poker', price: 7000, image: 'public/uploads/products/poker.png' },
        { id: 5, name: 'Chicharrón Frito', price: 18000, image: 'public/uploads/products/chicharron.png' },
        { id: 6, name: 'Limonada de Coco', price: 9000, image: 'public/uploads/products/limonada.png' },
        { id: 7, name: 'Patacones con Hogao', price: 14000, image: 'https://images.unsplash.com/photo-1599307767316-776533bb941c?auto=format&fit=crop&q=80&w=300&h=200' },
        { id: 8, name: 'Picada Mixta', price: 45000, image: 'https://images.unsplash.com/photo-1544124499-58912cbddaad?auto=format&fit=crop&q=80&w=300&h=200' }
    ];

    let cart = [];

    function renderProducts(filter = '') {
        const grid = document.getElementById('productGrid');
        const noMsg = document.getElementById('noProductsMsg');
        grid.innerHTML = '';

        const filtered = products.filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));

        if (filtered.length === 0) {
            noMsg.classList.remove('d-none');
        } else {
            noMsg.classList.add('d-none');
            filtered.forEach(product => {
                const card = `
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="${product.image}" alt="${product.name}" onerror="this.src='https://placehold.co/300x200?text=Comida'">
                        </div>
                        <div class="product-info">
                            <div class="product-title">${product.name}</div>
                            <div class="product-price">$ ${product.price.toLocaleString('de-DE')}</div>
                        </div>
                        <div class="product-actions">
                            <input type="number" value="1" min="1" class="qty-input" id="qty-${product.id}">
                            <button class="btn-add" onclick="addToCart(${product.id})">Agregar</button>
                        </div>
                    </div>
                `;
                grid.insertAdjacentHTML('beforeend', card);
            });
        }
    }

    function addToCart(productId) {
        const product = products.find(p => p.id === productId);
        const qty = parseInt(document.getElementById(`qty-${productId}`).value);

        const existing = cart.find(item => item.id === productId);
        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({ ...product, qty });
        }

        updateCart();
    }

    function changeQty(productId, amount) {
        const item = cart.find(i => i.id === productId);
        if (item) {
            item.qty += amount;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id !== productId);
            }
            updateCart();
        }
    }

    function updateCart() {
        const container = document.getElementById('cartItemsContainer');
        const totalArea = document.getElementById('cartTotalArea');
        const totalDisplay = document.getElementById('cartTotalDisplay');
        const badge = document.getElementById('cartBadgeCount');

        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = '<p class="cart-empty-msg">El carrito está vacío.</p>';
            totalArea.classList.add('d-none');
            badge.innerText = '0';
            return;
        }

        totalArea.classList.remove('d-none');
        let total = 0;
        let count = 0;

        cart.forEach(item => {
            total += item.price * item.qty;
            count += item.qty;

            const itemEl = `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">$ ${item.price.toLocaleString('de-DE')} x ${item.qty}</div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="btn-cart-qty" onclick="changeQty(${item.id}, -1)">-</button>
                        <span class="fw-bold">${item.qty}</span>
                        <button class="btn-cart-qty" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemEl);
        });

        totalDisplay.innerText = `$ ${total.toLocaleString('de-DE')}`;
        badge.innerText = count;
    }

    document.getElementById('productSearch').addEventListener('input', (e) => {
        renderProducts(e.target.value);
    });

    document.getElementById('cajaToggle').addEventListener('change', (e) => {
        const label = document.getElementById('cajaStatusLabel');
        if (e.target.checked) {
            label.innerText = 'Caja Abierta';
            label.style.color = '#198754';
        } else {
            label.innerText = 'Caja Cerrada';
            label.style.color = '#dc3545';
        }
    });

    // Initial render
    renderProducts();
</script>

<?php include 'views/layouts/footer.php'; ?>