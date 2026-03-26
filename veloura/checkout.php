<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = getCurrentUser();

require_once __DIR__ . '/backend/config/database.php';
$database = new Database();
$db = $database->getConnection();

// جلب عدد المنتجات في السلة
$cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
$cart_count_stmt = $db->prepare($cart_count_query);
$cart_count_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_count_stmt->execute();
$cart_count_result = $cart_count_stmt->fetch(PDO::FETCH_ASSOC);
$cart_count = $cart_count_result['total'] ?? 0;

// جلب محتويات السلة
$cart_query = "SELECT c.id as cart_id, c.product_id, c.quantity, p.name, p.price, p.image
               FROM cart c
               JOIN products p ON c.product_id = p.id
               WHERE c.user_id = :user_id";
$cart_stmt = $db->prepare($cart_query);
$cart_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_stmt->execute();
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Veloura</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { accent: '#c4a27a', 'accent-dark': '#a5835a', 'accent-light': '#e8d9cc' },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'serif': ['Playfair Display', 'serif'] },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                        'fade-in': 'fadeIn 0.5s ease forwards',
                        'scale-in': 'scaleIn 0.4s ease forwards',
                        'slide-in-right': 'slideInRight 0.3s ease forwards',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="./backend/assets/images/v.png">
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.6s ease forwards; }
        .animate-fadeIn { animation: fadeIn 0.5s ease forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease forwards; }
        .animate-slideInRight { animation: slideInRight 0.3s ease forwards; }
        .gradient-text {
            background: linear-gradient(135deg, #c4a27a 0%, #a5835a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        input, textarea, select {
            transition: all 0.3s ease;
        }
        input:focus, textarea:focus, select:focus {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">

    <!-- Loading Screen -->
    <div class="loading-screen fixed inset-0 bg-white dark:bg-gray-900 flex items-center justify-center z-50 transition-opacity duration-500" id="loadingScreen">
        <div class="loader w-12 h-12 border-3 border-gray-200 dark:border-gray-700 border-t-accent rounded-full animate-spin"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 z-50 transition-all duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="font-serif text-2xl font-bold gradient-text hover:scale-105 transition-transform duration-300">VELOURA</a>
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all hover:after:w-full">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all hover:after:w-full">Products</a>
                    <a href="cart.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count absolute -top-2 -right-3 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="about.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all hover:after:w-full">About</a>
                    <a href="contact.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all hover:after:w-full">Contact</a>
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-accent transition-colors">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span><?php echo htmlspecialchars($user['name']); ?></span>
                            <i class="fas fa-chevron-down text-xs transition-transform group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="profile.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"><i class="fas fa-user mr-2"></i> Profile</a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="admin.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"><i class="fas fa-crown mr-2"></i> Admin</a>
                            <?php endif; ?>
                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 transition-colors"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Page Header with Animation -->
    <section class="pt-32 pb-16 text-center bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800 relative overflow-hidden">
        <div class="absolute inset-0 opacity-30">
            <div class="absolute top-20 left-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-80 h-80 bg-accent/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <span class="inline-block bg-accent-light text-accent-dark px-4 py-2 rounded-full text-sm font-semibold tracking-wide mb-4 animate-fadeUp">Secure Checkout</span>
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4 animate-fadeUp delay-100">Complete Your <span class="gradient-text">Order</span></h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl mx-auto animate-fadeUp delay-200">Fill in your details to complete your purchase</p>
        </div>
    </section>

    <!-- Checkout Section -->
    <section class="py-16 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 animate-fadeUp delay-100">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700 p-6 md:p-8">
                        <h2 class="font-serif text-2xl font-semibold mb-6 flex items-center gap-2">
                            <i class="fas fa-user text-accent"></i> Customer Information
                        </h2>

                        <form id="checkoutForm" class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="group">
                                    <label class="block text-sm font-medium mb-2">First Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="first-name" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="John" required>
                                </div>
                                <div class="group">
                                    <label class="block text-sm font-medium mb-2">Last Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="last-name" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="Doe" required>
                                </div>
                            </div>

                            <div class="group">
                                <label class="block text-sm font-medium mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 cursor-not-allowed" readonly disabled>
                                <input type="hidden" id="email-hidden" value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>

                            <div class="group">
                                <label class="block text-sm font-medium mb-2">Phone Number <span class="text-red-500">*</span></label>
                                <input type="tel" id="phone" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="+1 (555) 123-4567" required>
                            </div>

                            <div class="group">
                                <label class="block text-sm font-medium mb-2">Shipping Address <span class="text-red-500">*</span></label>
                                <input type="text" id="address" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="123 Luxury Avenue" required>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="group">
                                    <label class="block text-sm font-medium mb-2">City <span class="text-red-500">*</span></label>
                                    <input type="text" id="city" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="Beverly Hills" required>
                                </div>
                                <div class="group">
                                    <label class="block text-sm font-medium mb-2">Postal Code</label>
                                    <input type="text" id="postal-code" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 group-hover:shadow-md" placeholder="90210">
                                </div>
                            </div>

                            <div class="group">
                                <label class="block text-sm font-medium mb-2">Order Notes (Optional)</label>
                                <textarea id="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-300 resize-none group-hover:shadow-md" placeholder="Special delivery instructions, gift message, etc."></textarea>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary with Animation -->
                <div class="lg:col-span-1 animate-fadeUp delay-200">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700 p-6 sticky top-24">
                        <h2 class="font-serif text-xl font-semibold mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                            <i class="fas fa-receipt text-accent"></i> Order Summary
                        </h2>

                        <div id="checkout-items" class="space-y-3 max-h-80 overflow-y-auto mb-4">
                            <?php if (count($cart_items) > 0): ?>
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700 animate-slideInRight">
                                        <div class="flex-1">
                                            <p class="font-medium text-sm"><?php echo htmlspecialchars($item['name']); ?></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Qty: <?php echo $item['quantity']; ?></p>
                                        </div>
                                        <p class="font-semibold text-accent text-sm">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-shopping-bag text-3xl mb-2 opacity-50"></i>
                                    <p>Your cart is empty</p>
                                    <a href="products.php" class="inline-block mt-3 text-accent hover:text-accent-dark transition-colors">Continue Shopping →</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 space-y-3">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span class="font-medium">$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Shipping</span>
                                <span class="text-green-600">Free</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200 dark:border-gray-700">
                                <span>Total</span>
                                <span id="checkout-total" class="text-accent">$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                        </div>

                        <?php if (count($cart_items) > 0): ?>
                            <button type="button" onclick="placeOrder()" class="w-full bg-accent hover:bg-accent-dark text-white font-semibold py-3 rounded-full mt-6 transition-all duration-300 hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center gap-2 group">
                                <i class="fas fa-lock group-hover:scale-110 transition-transform"></i> Place Order
                            </button>
                        <?php else: ?>
                            <a href="products.php" class="block w-full bg-gray-400 text-white text-center font-semibold py-3 rounded-full mt-6 transition-all duration-300">
                                <i class="fas fa-shopping-bag mr-2"></i> Shop Now
                            </a>
                        <?php endif; ?>

                        <p class="text-xs text-center text-gray-500 dark:text-gray-400 mt-4">
                            <i class="fas fa-shield-alt mr-1"></i> Secure payment. Your information is protected.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Badges with Animation -->
    <section class="py-12 bg-gray-50 dark:bg-gray-800/50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="animate-fadeUp hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-accent/20 transition-colors">
                        <i class="fas fa-lock text-2xl text-accent"></i>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Secure Payment</p>
                </div>
                <div class="animate-fadeUp delay-100 hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-truck text-2xl text-accent"></i>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Free Shipping</p>
                </div>
                <div class="animate-fadeUp delay-200 hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-undo-alt text-2xl text-accent"></i>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">30-Day Returns</p>
                </div>
                <div class="animate-fadeUp delay-300 hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-headset text-2xl text-accent"></i>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">24/7 Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer with Modern Design -->
    <footer class="bg-gray-900 text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="animate-fadeUp">
                    <h3 class="font-serif text-2xl font-bold gradient-text mb-4">VELOURA</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Luxury perfumes crafted for those who appreciate the finest things in life.</p>
                </div>
                <div class="animate-fadeUp delay-100">
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-accent transition-colors hover:translate-x-1 inline-block">Home</a></li>
                        <li><a href="products.php" class="hover:text-accent transition-colors hover:translate-x-1 inline-block">Products</a></li>
                        <li><a href="about.php" class="hover:text-accent transition-colors hover:translate-x-1 inline-block">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-accent transition-colors hover:translate-x-1 inline-block">Contact</a></li>
                    </ul>
                </div>
                <div class="animate-fadeUp delay-200">
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2 w-5"></i> info@veloura.com</li>
                        <li><i class="fas fa-phone mr-2 w-5"></i> +201010860595</li>
                        <li><i class="fas fa-map-marker-alt mr-2 w-5"></i> Minya, EGYPT</li>
                    </ul>
                </div>
                <div class="animate-fadeUp delay-300">
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all duration-300 hover:scale-110"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all duration-300 hover:scale-110"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all duration-300 hover:scale-110"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>© 2026 Veloura. Made with by <span class="text-accent font-medium">Mahmoud Wael</span></p>
            </div>
        </div>
    </footer>

    <!-- Theme Toggle & Scroll Top with Modern Design -->
    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 hover:scale-110" id="themeToggle">
        <i class="fas fa-moon text-gray-700 dark:text-gray-300" id="themeIcon"></i>
    </div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 opacity-0 invisible hover:scale-110" id="scrollTop">
        <i class="fas fa-arrow-up text-gray-700 dark:text-gray-300"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Loading Screen
        window.addEventListener('load', function() {
            const loading = document.getElementById('loadingScreen');
            if (loading) {
                setTimeout(() => {
                    loading.style.opacity = '0';
                    setTimeout(() => {
                        loading.style.display = 'none';
                    }, 300);
                }, 500);
            }
        });

        // Show Notification Function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed bottom-24 right-6 bg-${type === 'success' ? 'accent' : 'red-500'} text-white px-5 py-3 rounded-full text-sm font-medium shadow-lg z-50 animate-slideInRight`;
            notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i> ${message}`;
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Place Order Function
        async function placeOrder() {
            const firstName = document.getElementById('first-name')?.value;
            const lastName = document.getElementById('last-name')?.value;
            const email = document.getElementById('email-hidden')?.value;
            const phone = document.getElementById('phone')?.value;
            const address = document.getElementById('address')?.value;
            const city = document.getElementById('city')?.value;
            const postalCode = document.getElementById('postal-code')?.value;
            const notes = document.getElementById('notes')?.value;

            if (!firstName || !lastName || !phone || !address || !city) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            const fullAddress = `${address}, ${city} ${postalCode || ''}`.trim();

            const orderData = {
                shipping_address: fullAddress,
                customer: {
                    firstName: firstName,
                    lastName: lastName,
                    email: email,
                    phone: phone,
                    address: address,
                    city: city,
                    postalCode: postalCode || '',
                    notes: notes || ''
                }
            };

            try {
                const response = await fetch('backend/api/place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(orderData)
                });
                const result = await response.json();

                if (result.success) {
                    showNotification('Order placed successfully! Thank you for shopping with Veloura.', 'success');
                    setTimeout(() => {
                        window.location.href = 'products.php';
                    }, 2000);
                } else {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Failed to place order. Please try again.', 'error');
            }
        }
    </script>
</body>
</html>