<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = getCurrentUser();

// جلب عدد المنتجات في السلة
require_once __DIR__ . '/backend/config/database.php';
$database = new Database();
$db = $database->getConnection();

$cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
$cart_count_stmt = $db->prepare($cart_count_query);
$cart_count_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_count_stmt->execute();
$cart_count_result = $cart_count_stmt->fetch(PDO::FETCH_ASSOC);
$cart_count = $cart_count_result['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Veloura</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        accent: '#c4a27a',
                        'accent-dark': '#a5835a',
                        'accent-light': '#e8d9cc'
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif']
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                        'fade-in': 'fadeIn 0.5s ease forwards',
                        'scale-in': 'scaleIn 0.4s ease forwards',
                    }
                }
            }
        }
    </script>
    <link rel="icon" type="image/png" href="./backend/assets/images/v.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
        .animate-fadeUp { animation: fadeUp 0.6s ease forwards; }
        .animate-fadeIn { animation: fadeIn 0.5s ease forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease forwards; }
        .gradient-text {
            background: linear-gradient(135deg, #c4a27a 0%, #a5835a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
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
                <a href="index.php" class="font-serif text-2xl font-bold gradient-text">VELOURA</a>

                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors">Products</a>
                    <a href="cart.php" class="cart-link text-gray-600 dark:text-gray-400 hover:text-accent transition-colors relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count absolute -top-2 -right-3 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="about.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors">About</a>
                    <a href="contact.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition-colors">Contact</a>

                    <div class="relative group">
                        <button class="flex items-center gap-2 text-accent font-medium">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span><?php echo htmlspecialchars($user['name']); ?></span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="admin.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <i class="fas fa-crown mr-2"></i> Admin Dashboard
                                </a>
                            <?php endif; ?>
                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Page Header -->
    <section class="pt-32 pb-16 text-center bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4">
            <span class="inline-block bg-accent-light text-accent-dark px-4 py-2 rounded-full text-sm font-semibold tracking-wide mb-4 animate-fadeUp">My Account</span>
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4 animate-fadeUp delay-100">My <span class="gradient-text">Profile</span></h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl mx-auto animate-fadeUp delay-200">
                Welcome back, <span class="text-accent font-semibold"><?php echo htmlspecialchars($user['name']); ?></span>
            </p>
        </div>
    </section>

    <!-- Profile Content -->
    <section class="py-16 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Profile Card -->
                <div class="animate-fadeUp">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 text-center">
                        <div class="w-32 h-32 bg-gradient-to-br from-accent/20 to-accent-light rounded-full flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-user-circle text-6xl text-accent"></i>
                        </div>
                        <h2 class="font-serif text-2xl font-bold mb-2"><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p class="text-gray-500 dark:text-gray-400 mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="inline-block px-4 py-1 bg-accent/10 text-accent rounded-full text-sm font-semibold">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-calendar-alt mr-2"></i> Member since 2026
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="lg:col-span-2 animate-fadeUp delay-100">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 md:p-8 mb-8">
                        <h3 class="font-serif text-xl font-semibold mb-6 flex items-center gap-2">
                            <i class="fas fa-info-circle text-accent"></i> Account Information
                        </h3>
                        <div class="space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center py-3 border-b border-gray-100 dark:border-gray-700">
                                <span class="w-32 text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</span>
                                <span class="text-gray-800 dark:text-gray-200"><?php echo htmlspecialchars($user['name']); ?></span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center py-3 border-b border-gray-100 dark:border-gray-700">
                                <span class="w-32 text-sm font-medium text-gray-500 dark:text-gray-400">Email Address</span>
                                <span class="text-gray-800 dark:text-gray-200"><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center py-3 border-b border-gray-100 dark:border-gray-700">
                                <span class="w-32 text-sm font-medium text-gray-500 dark:text-gray-400">Account Type</span>
                                <span class="inline-block px-2 py-0.5 bg-accent/10 text-accent rounded-full text-xs font-semibold"><?php echo ucfirst($user['role']); ?></span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center py-3">
                                <span class="w-32 text-sm font-medium text-gray-500 dark:text-gray-400">Member Since</span>
                                <span class="text-gray-800 dark:text-gray-200">January 2026</span>
                            </div>
                        </div>
                    </div>

                    <!-- Order History -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 md:p-8">
                        <h3 class="font-serif text-xl font-semibold mb-6 flex items-center gap-2">
                            <i class="fas fa-history text-accent"></i> Order History
                        </h3>
                        <div id="order-list" class="space-y-4">
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <i class="fas fa-shopping-bag text-3xl mb-3 opacity-50"></i>
                                <p>No orders yet. Start shopping!</p>
                                <a href="products.php" class="inline-block mt-3 text-accent hover:text-accent-dark transition-colors">
                                    Browse Products <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="font-serif text-2xl font-bold gradient-text mb-4">VELOURA</h3>
                    <p class="text-gray-400 text-sm">Luxury perfumes crafted for those who appreciate the finest things in life.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-accent transition-colors">Home</a></li>
                        <li><a href="products.php" class="hover:text-accent transition-colors">Products</a></li>
                        <li><a href="about.php" class="hover:text-accent transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-accent transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> info@veloura.com</li>
                        <li><i class="fas fa-phone mr-2"></i>+201010860595</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Minya, EGYPT</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition-all"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>© 2026 Veloura. Made by <span class="text-accent">Mahmoud Wael</span></p>
            </div>
        </div>
    </footer>

    <!-- Theme Toggle & Scroll Top -->
    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105" id="themeToggle">
        <i class="fas fa-moon text-gray-700 dark:text-gray-300" id="themeIcon"></i>
    </div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 opacity-0 invisible hover:scale-105" id="scrollTop">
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

        // Load order history from localStorage
        function loadOrderHistory() {
            const orders = JSON.parse(localStorage.getItem('veloura_orders')) || [];
            const orderList = document.getElementById('order-list');

            if (orders.length === 0) {
                orderList.innerHTML = `
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <i class="fas fa-shopping-bag text-3xl mb-3 opacity-50"></i>
                        <p>No orders yet. Start shopping!</p>
                        <a href="products.php" class="inline-block mt-3 text-accent hover:text-accent-dark transition-colors">
                            Browse Products <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                `;
                return;
            }

            orderList.innerHTML = orders.slice(0, 5).map(order => `
                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 hover:shadow-md transition-all duration-300">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-accent">${order.orderId || 'ORD-' + new Date(order.orderDate).getTime()}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">${new Date(order.orderDate).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full text-xs font-semibold">Completed</span>
                    </div>
                    <div class="space-y-1">
                        ${order.items.slice(0, 2).map(item => `
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">${item.name} x ${item.quantity}</span>
                                <span class="font-medium">$${(item.price * item.quantity).toFixed(2)}</span>
                            </div>
                        `).join('')}
                        ${order.items.length > 2 ? `<p class="text-xs text-gray-400">+${order.items.length - 2} more items</p>` : ''}
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700 flex justify-between">
                        <span class="font-semibold">Total</span>
                        <span class="font-bold text-accent">$${order.total.toFixed(2)}</span>
                    </div>
                </div>
            `).join('');
        }

        document.addEventListener('DOMContentLoaded', loadOrderHistory);
    </script>
</body>
</html>