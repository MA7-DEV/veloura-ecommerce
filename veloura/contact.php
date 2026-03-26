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
    <title>Contact Us | Veloura</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { accent: '#c4a27a', 'accent-dark': '#a5835a', 'accent-light': '#e8d9cc' },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'serif': ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="./backend/assets/images/v.png">
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #c4a27a 0%, #a5835a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .animate-fadeUp {
            animation: fadeUp 0.6s ease forwards;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">

    <div class="loading-screen fixed inset-0 bg-white dark:bg-gray-900 flex items-center justify-center z-50" id="loadingScreen">
        <div class="loader w-12 h-12 border-3 border-gray-200 dark:border-gray-700 border-t-accent rounded-full animate-spin"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="font-serif text-2xl font-bold gradient-text">VELOURA</a>
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Products</a>
                    <a href="cart.php" class="cart-link text-gray-600 dark:text-gray-400 hover:text-accent transition relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count absolute -top-2 -right-3 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="about.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">About</a>
                    <a href="contact.php" class="text-accent font-medium relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-accent">Contact</a>
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-accent">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span><?php echo htmlspecialchars($user['name']); ?></span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <a href="profile.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fas fa-user mr-2"></i> Profile</a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="admin.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fas fa-crown mr-2"></i> Admin</a>
                            <?php endif; ?>
                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 text-center bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4">
            <span class="inline-block bg-accent-light text-accent-dark px-4 py-2 rounded-full text-sm font-semibold tracking-wide mb-4 animate-fadeUp">Get in Touch</span>
            <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fadeUp delay-100">Let's <span class="gradient-text">Connect</span></h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl mx-auto animate-fadeUp delay-200">We'd love to hear from you. Whether you have a question, feedback, or just want to say hello.</p>
        </div>
    </section>

    <!-- Contact Form & Info -->
    <section class="py-20 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Information -->
                <div class="space-y-8 animate-fadeUp">
                    <div>
                        <h2 class="font-serif text-2xl md:text-3xl font-bold mb-4">Get in Touch</h2>
                        <p class="text-gray-600 dark:text-gray-400">Our team is here to assist you. Reach out through any of the channels below.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl hover:shadow-md transition-all duration-300">
                            <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-accent text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Visit Us</h3>
                                <p class="text-gray-600 dark:text-gray-400">Minya, EGYPT</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl hover:shadow-md transition-all duration-300">
                            <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-accent text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Email Us</h3>
                                <p class="text-gray-600 dark:text-gray-400">info@veloura.com</p>
                                <p class="text-gray-600 dark:text-gray-400">support@veloura.com</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl hover:shadow-md transition-all duration-300">
                            <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-accent text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Call Us</h3>
                                <p class="text-gray-600 dark:text-gray-400">+201010860595</p>
                                <p class="text-gray-600 dark:text-gray-400">Mon-Fri, 9am - 6pm </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-4">Follow Us</h3>
                        <div class="flex gap-4">
                            <a href="#" class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all duration-300"><i class="fab fa-facebook-f text-lg"></i></a>
                            <a href="#" class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all duration-300"><i class="fab fa-instagram text-lg"></i></a>
                            <a href="#" class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all duration-300"><i class="fab fa-twitter text-lg"></i></a>
                            <a href="#" class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all duration-300"><i class="fab fa-pinterest text-lg"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 shadow-lg animate-fadeUp delay-200">
                    <h2 class="font-serif text-2xl font-bold mb-6">Send a Message</h2>
                    <form id="contactForm" class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Your Name</label>
                                <input type="text" id="name" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition" placeholder="John Doe" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Your Email</label>
                                <input type="email" id="email" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition" placeholder="hello@veloura.com" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Subject</label>
                            <input type="text" id="subject" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition" placeholder="How can we help?">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Your Message</label>
                            <textarea id="message" rows="5" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 focus:ring-2 focus:ring-accent focus:border-transparent transition resize-none" placeholder="Tell us what's on your mind..." required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-accent hover:bg-accent-dark text-white font-semibold py-3 rounded-xl transition-all duration-300 hover:shadow-lg transform hover:-translate-y-0.5">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-10">
        <div class="container mx-auto px-4">
            <div class="rounded-2xl overflow-hidden shadow-lg">
                <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110112.76348451265!2d30.673843519126433!3d28.121905761602973!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145b3f3f3f3f3f3f%3A0x3f3f3f3f3f3f3f3f!2z2YXYs9mG2Ycg2KfZhNmF2K3Yp9mG!5e0!3m2!1sar!2seg!4v1700000000000!5m2!1sar!2seg"
    width="100%"
    height="400"
    style="border:0;"
    allowfullscreen=""
    loading="lazy">
</iframe>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800/50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-accent text-sm uppercase tracking-wider font-semibold">FAQ</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2">Frequently Asked Questions</h2>
                <div class="w-16 h-0.5 bg-accent mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-truck text-accent text-xl mb-3"></i>
                    <h3 class="font-semibold text-lg mb-2">How long does shipping take?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Free worldwide shipping. Orders arrive within 3-5 business days.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-undo-alt text-accent text-xl mb-3"></i>
                    <h3 class="font-semibold text-lg mb-2">What's your return policy?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">30-day returns on all unused, unopened products.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-gem text-accent text-xl mb-3"></i>
                    <h3 class="font-semibold text-lg mb-2">Are your products authentic?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">100% authentic, handcrafted in France with premium ingredients.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-headset text-accent text-xl mb-3"></i>
                    <h3 class="font-semibold text-lg mb-2">How to contact support?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Email us at support@veloura.com or use the contact form above.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div><h3 class="font-serif text-2xl font-bold gradient-text mb-4">VELOURA</h3><p class="text-gray-400 text-sm">Luxury perfumes crafted for those who appreciate the finest things in life.</p></div>
                <div><h4 class="font-semibold mb-4">Quick Links</h4><ul class="space-y-2 text-gray-400"><li><a href="index.php" class="hover:text-accent">Home</a></li><li><a href="products.php" class="hover:text-accent">Products</a></li><li><a href="about.php" class="hover:text-accent">About Us</a></li><li><a href="contact.php" class="hover:text-accent">Contact</a></li></ul></div>
                <div><h4 class="font-semibold mb-4">Contact</h4><ul class="space-y-2 text-gray-400"><li><i class="fas fa-envelope mr-2"></i> info@veloura.com</li><li><i class="fas fa-phone mr-2"></i>+201010860595</li><li><i class="fas fa-map-marker-alt mr-2"></i>Minya, EGYPT</li></ul></div>
                <div><h4 class="font-semibold mb-4">Follow Us</h4><div class="flex gap-4"><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-facebook-f"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-instagram"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-twitter"></i></a></div></div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm"><p>© 2026 Veloura. Made by <span class="text-accent">Mahmoud Wael</span></p></div>
        </div>
    </footer>

    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50" id="themeToggle"><i class="fas fa-moon" id="themeIcon"></i></div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 opacity-0 invisible" id="scrollTop"><i class="fas fa-arrow-up"></i></div>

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

        // Contact Form Submit
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Create notification
            const notification = document.createElement('div');
            notification.className = 'notification fixed bottom-24 right-6 bg-accent text-white px-5 py-3 rounded-full text-sm font-medium shadow-lg z-50';
            notification.innerHTML = '<i class="fas fa-check-circle mr-2"></i> ✨ Thank you for your message! We will get back to you soon.';
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 3000);

            this.reset();
        });
    </script>
</body>
</html>