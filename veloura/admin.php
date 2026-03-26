<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$user = getCurrentUser();

require_once __DIR__ . '/backend/config/database.php';
$database = new Database();
$db = $database->getConnection();

// جلب الإحصائيات
$products_count = $db->query("SELECT COUNT(*) as total FROM products")->fetch(PDO::FETCH_ASSOC)['total'];
$users_count = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch(PDO::FETCH_ASSOC)['total'];
$orders_count = $db->query("SELECT COUNT(*) as total FROM orders")->fetch(PDO::FETCH_ASSOC)['total'];
$revenue = $db->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// جلب المنتجات
$products = $db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// معالجة إضافة/تعديل/حذف المنتج
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $gender = $_POST['gender'];
        $image = trim($_POST['image']);
        $description = trim($_POST['description']);
        $story = trim($_POST['story']);
        $stock = intval($_POST['stock']);

        $stmt = $db->prepare("INSERT INTO products (name, price, category, gender, image, description, story, stock) VALUES (:name, :price, :category, :gender, :image, :description, :story, :stock)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':story', $story);
        $stmt->bindParam(':stock', $stock);

        if ($stmt->execute()) {
            $message = 'Product added successfully!';
            $message_type = 'success';
            header('Location: admin.php?msg=' . urlencode($message) . '&type=success');
            exit;
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $gender = $_POST['gender'];
        $image = trim($_POST['image']);
        $description = trim($_POST['description']);
        $story = trim($_POST['story']);
        $stock = intval($_POST['stock']);

        $stmt = $db->prepare("UPDATE products SET name=:name, price=:price, category=:category, gender=:gender, image=:image, description=:description, story=:story, stock=:stock WHERE id=:id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':story', $story);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $message = 'Product updated successfully!';
            $message_type = 'success';
            header('Location: admin.php?msg=' . urlencode($message) . '&type=success');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $message = 'Product deleted successfully!';
            $message_type = 'success';
            header('Location: admin.php?msg=' . urlencode($message) . '&type=success');
            exit;
        }
    }
}

// جلب رسالة من URL
if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
    $message_type = $_GET['type'] ?? 'success';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veloura | Admin Dashboard</title>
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
        .modal {
            transition: opacity 0.3s ease;
        }
        .modal.hidden {
            display: none;
            opacity: 0;
        }
        .modal:not(.hidden) {
            display: flex;
            opacity: 1;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white">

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
                    <a href="admin.php" class="text-accent font-medium relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-accent">Admin</a>
                    <a href="logout.php" class="text-gray-600 dark:text-gray-400 hover:text-red-500 transition">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>
    <main class="pt-24 pb-12 px-4">
        <div class="container mx-auto">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h1 class="font-serif text-3xl md:text-4xl font-bold gradient-text mb-2">Admin Dashboard</h1>
                    <p class="text-gray-500 dark:text-gray-400">Welcome back, <?php echo htmlspecialchars($user['name']); ?></p>
                </div>
                <button onclick="openAddModal()" class="bg-accent hover:bg-accent-dark text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-xl <?php echo $message_type === 'success' ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div><p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Products</p><h3 class="text-3xl font-bold"><?php echo $products_count; ?></h3></div>
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center"><i class="fas fa-box text-2xl text-accent"></i></div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div><p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Active Users</p><h3 class="text-3xl font-bold"><?php echo $users_count; ?></h3></div>
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center"><i class="fas fa-users text-2xl text-accent"></i></div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div><p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Orders</p><h3 class="text-3xl font-bold"><?php echo $orders_count; ?></h3></div>
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center"><i class="fas fa-shopping-cart text-2xl text-accent"></i></div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div><p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Revenue</p><h3 class="text-3xl font-bold text-accent">$<?php echo number_format($revenue, 2); ?></h3></div>
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center"><i class="fas fa-dollar-sign text-2xl text-accent"></i></div>
                    </div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="font-serif text-xl font-semibold flex items-center gap-2"><i class="fas fa-edit text-accent"></i> Manage Products</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="text-left py-3 px-4 font-semibold text-sm">ID</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Image</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Name</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Price</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Category</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Stock</th>
                                <th class="text-left py-3 px-4 font-semibold text-sm">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                <td class="py-3 px-4 text-sm"><?php echo $product['id']; ?></td>
                                <td class="py-3 px-4"><img src="./backend/<?php echo htmlspecialchars($product['image'] ?: 'assets/images/placeholder.jpg'); ?>" class="w-12 h-12 rounded-lg object-cover" onerror="this.src='https://placehold.co/50x50?text=No+Image'"></td>
                                <td class="py-3 px-4 font-medium"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="py-3 px-4"><span class="text-accent font-bold">$<?php echo number_format($product['price'], 2); ?></span></td>
                                <td class="py-3 px-4"><span class="px-2 py-1 bg-accent/10 text-accent rounded-full text-xs"><?php echo $product['category']; ?></span></td>
                                <td class="py-3 px-4"><?php echo $product['stock']; ?></td>
                                <td class="py-3 px-4">
                                    <button onclick="editProduct(<?php echo $product['id']; ?>)" class="text-accent hover:text-accent-dark p-2 rounded-lg hover:bg-accent/10"><i class="fas fa-edit"></i></button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-2 rounded-lg hover:bg-red-50"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add/Edit Modal -->
    <div id="productModal" class="modal hidden fixed inset-0 bg-black/50 z-50 items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white dark:bg-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="font-serif text-xl font-semibold" id="modalTitle">Add Product</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                <form method="POST" id="productForm">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="productId">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><label class="block text-sm font-medium mb-2">Product Name *</label><input type="text" name="name" id="productName" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700" required></div>
                        <div><label class="block text-sm font-medium mb-2">Price ($) *</label><input type="number" name="price" id="productPrice" step="0.01" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700" required></div>
                        <div><label class="block text-sm font-medium mb-2">Category</label><select name="category" id="productCategory" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700"><option value="oriental">Oriental</option><option value="floral">Floral</option><option value="fresh">Fresh</option><option value="woody">Woody</option></select></div>
                        <div><label class="block text-sm font-medium mb-2">Gender</label><select name="gender" id="productGender" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700"><option value="men">Men</option><option value="women">Women</option><option value="unisex">Unisex</option></select></div>
                        <div class="md:col-span-2"><label class="block text-sm font-medium mb-2">Image URL</label><input type="text" name="image" id="productImage" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700" placeholder="assets/images/product.jpg"></div>
                        <div class="md:col-span-2"><label class="block text-sm font-medium mb-2">Description</label><textarea name="description" id="productDescription" rows="2" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700"></textarea></div>
                        <div class="md:col-span-2"><label class="block text-sm font-medium mb-2">Product Story</label><textarea name="story" id="productStory" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700"></textarea></div>
                        <div><label class="block text-sm font-medium mb-2">Stock</label><input type="number" name="stock" id="productStock" value="10" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700"></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" onclick="closeModal()" class="px-5 py-2 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-accent hover:bg-accent-dark text-white rounded-xl">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50" id="themeToggle"><i class="fas fa-moon" id="themeIcon"></i></div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 opacity-0 invisible" id="scrollTop"><i class="fas fa-arrow-up"></i></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        window.addEventListener('load', function() {
            const loading = document.getElementById('loadingScreen');
            if (loading) {
                setTimeout(() => { loading.style.opacity = '0'; setTimeout(() => { loading.style.display = 'none'; }, 300); }, 500);
            }
        });

        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = 'Add Product';
            document.getElementById('formAction').value = 'add';
            document.getElementById('productId').value = '';
            document.getElementById('productName').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productCategory').value = 'oriental';
            document.getElementById('productGender').value = 'unisex';
            document.getElementById('productImage').value = '';
            document.getElementById('productDescription').value = '';
            document.getElementById('productStory').value = '';
            document.getElementById('productStock').value = '10';
            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('productModal').classList.add('flex');
        }

        function editProduct(id) {
            <?php foreach ($products as $product): ?>
            if (id == <?php echo $product['id']; ?>) {
                document.getElementById('modalTitle').innerHTML = 'Edit Product';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('productId').value = '<?php echo $product['id']; ?>';
                document.getElementById('productName').value = '<?php echo addslashes($product['name']); ?>';
                document.getElementById('productPrice').value = '<?php echo $product['price']; ?>';
                document.getElementById('productCategory').value = '<?php echo $product['category']; ?>';
                document.getElementById('productGender').value = '<?php echo $product['gender']; ?>';
                document.getElementById('productImage').value = '<?php echo $product['image']; ?>';
                document.getElementById('productDescription').value = '<?php echo addslashes($product['description']); ?>';
                document.getElementById('productStory').value = '<?php echo addslashes($product['story']); ?>';
                document.getElementById('productStock').value = '<?php echo $product['stock']; ?>';
                document.getElementById('productModal').classList.remove('hidden');
                document.getElementById('productModal').classList.add('flex');
            }
            <?php endforeach; ?>
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.getElementById('productModal').classList.remove('flex');
        }

        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>