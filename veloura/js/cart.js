function loadCart() {
    const container = document.getElementById('cart-items-container');
    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart-message text-center py-16 px-4 animate-fadeIn">
                <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-bag text-4xl text-gray-400 dark:text-gray-500"></i>
                </div>
                <h3 class="font-serif text-2xl font-semibold mb-3">Your cart is empty</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Browse our collection and add some luxury fragrances</p>
                <a href="products.php" class="inline-flex items-center gap-2 bg-accent hover:bg-accent-dark text-white px-6 py-3 rounded-full font-semibold transition-all duration-300 hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
            </div>
        `;
        document.getElementById('subtotal').textContent = '$0.00';
        document.getElementById('total').textContent = '$0.00';
        return;
    }

    container.innerHTML = `
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            ${cart.map(item => `
                <div class="cart-item p-5 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all duration-300 animate-slideRight" data-id="${item.id}">
                    <div class="flex flex-col sm:flex-row gap-5">
                        <div class="w-full sm:w-28 h-28 bg-gray-100 dark:bg-gray-700 rounded-xl overflow-hidden flex-shrink-0">
                            <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/200x200?text=Veloura'">
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-semibold text-lg mb-1">${item.name}</h4>
                                    <p class="text-accent font-bold text-xl">$${item.price.toFixed(2)}</p>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center gap-2">
                                        <button onclick="updateCartQuantity(${item.id}, ${item.quantity - 1})" class="w-8 h-8 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all duration-300 flex items-center justify-center">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <span class="w-10 text-center font-medium">${item.quantity}</span>
                                        <button onclick="updateCartQuantity(${item.id}, ${item.quantity + 1})" class="w-8 h-8 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all duration-300 flex items-center justify-center">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                    <button onclick="removeFromCart(${item.id})" class="text-red-500 hover:text-red-600 transition-colors duration-300">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3 text-right">
                                <p class="font-semibold">Total: <span class="text-accent">$${(item.price * item.quantity).toFixed(2)}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('')}
        </div>
    `;

    const subtotal = getCartTotal();
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('total').textContent = `$${subtotal.toFixed(2)}`;
}

function updateCartQuantity(productId, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(productId);
    } else {
        updateCartItemQuantity(productId, newQuantity);
    }
}