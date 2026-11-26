
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEasy - Online Shopping</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .navbar {
            background: #212529;
        }

        .navbar-brand {
            color: #ffc107 !important;
            font-size: 26px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(120deg, #212529, #495057);
            color: white;
            padding: 75px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .category-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px #ddd;
        }

        .category-card i {
            font-size: 35px;
            color: #ffc107;
        }

        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px #ddd;
        }

        .product-card img {
            height: 220px;
            object-fit: cover;
        }

        .price {
            color: #198754;
            font-size: 20px;
            font-weight: bold;
        }

        .btn-shop {
            background: #ffc107;
            color: black;
            font-weight: bold;
            border: none;
        }

        .btn-shop:hover {
            background: #e0a800;
        }

        footer {
            background: #212529;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="#">Musthafa shoddddp</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#categories">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#products">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>

            <button class="btn btn-warning" onclick="viewCart()">
                <i class="bi bi-cart"></i>
                Cart (<span id="cartCount">0</span>)
            </button>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <h1>Welcome to ShopEasy</h1>
        <p class="lead">Discover amazing products at the best prices.</p>
        <a href="#products" class="btn btn-shop btn-lg mt-3">
            Shop Now
        </a>
    </div>
</section>


<!-- SEARCH BAR -->
<div class="container mt-4">
    <div class="input-group">
        <input type="text" id="searchInput"
            class="form-control"
            placeholder="Search products...">

        <button class="btn btn-warning" onclick="searchProducts()">
            <i class="bi bi-search"></i> Search
        </button>
    </div>
</div>


<!-- CATEGORIES -->
<section class="container my-5" id="categories">

    <h2 class="text-center mb-4">Shop by Categories</h2>

    <div class="row g-4">

        <div class="col-6 col-md-3">
            <div class="category-card">
                <i class="bi bi-phone"></i>
                <h5 class="mt-3">Electronics</h5>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="category-card">
                <i class="bi bi-handbag"></i>
                <h5 class="mt-3">Fashion</h5>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="category-card">
                <i class="bi bi-watch"></i>
                <h5 class="mt-3">Accessories</h5>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="category-card">
                <i class="bi bi-house"></i>
                <h5 class="mt-3">Home Decor</h5>
            </div>
        </div>

    </div>
</section>


<!-- PRODUCTS -->
<section class="container my-5" id="products">

    <h2 class="text-center mb-4">Featured Products</h2>

    <div class="row g-4" id="productList">

        <!-- Product 1 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 product-item">
            <div class="card product-card">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                    class="card-img-top" alt="Headphones">

                <div class="card-body">
                    <h5>Wireless Headphones</h5>
                    <p class="text-muted">High-quality sound experience.</p>
                    <p class="price">₹1,499</p>
                    <button class="btn btn-shop w-100"
                        onclick="addToCart('Wireless Headphones',1499)">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 product-item">
            <div class="card product-card">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                    class="card-img-top" alt="Watch">

                <div class="card-body">
                    <h5>Smart Watch</h5>
                    <p class="text-muted">Stylish smart watch.</p>
                    <p class="price">₹2,499</p>
                    <button class="btn btn-shop w-100"
                        onclick="addToCart('Smart Watch',2499)">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 product-item">
            <div class="card product-card">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500"
                    class="card-img-top" alt="Shoes">

                <div class="card-body">
                    <h5>Running Shoes</h5>
                    <p class="text-muted">Comfortable sports shoes.</p>
                    <p class="price">₹1,999</p>
                    <button class="btn btn-shop w-100"
                        onclick="addToCart('Running Shoes',1999)">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 4 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 product-item">
            <div class="card product-card">
                <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=500"
                    class="card-img-top" alt="Camera">

                <div class="card-body">
                    <h5>Digital Camera</h5>
                    <p class="text-muted">Capture beautiful moments.</p>
                    <p class="price">₹5,999</p>
                    <button class="btn btn-shop w-100"
                        onclick="addToCart('Digital Camera',5999)">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- CART MODAL -->
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Shopping Cart</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <ul id="cartItems" class="list-group mb-3"></ul>
                <h5>Total: ₹<span id="cartTotal">0</span></h5>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                    data-bs-dismiss="modal">Continue Shopping</button>
                <button class="btn btn-success" onclick="checkout()">
                    Checkout
                </button>
            </div>

        </div>
    </div>
</div>


<!-- FOOTER -->
<footer id="contact">
    <div class="container text-center">
        <h4>ShopEasy</h4>
        <p>Your one-stop online shopping destination.</p>
        <p>
            <i class="bi bi-envelope"></i> support@shopeasy.com
        </p>
        <p>© 2026 ShopEasy. All Rights Reserved.</p>
    </div>
</footer>


<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- CUSTOM JAVASCRIPT -->
<script>

    let cart = [];

    // Add product to cart
    function addToCart(name, price) {

        let existing = cart.find(item => item.name === name);

        if (existing) {
            existing.quantity++;
        } else {
            cart.push({
                name: name,
                price: price,
                quantity: 1
            });
        }

        updateCart();

        alert(name + " added to cart!");
    }

    // Update cart
    function updateCart() {

        let count = cart.reduce((sum, item) =>
            sum + item.quantity, 0);

        document.getElementById("cartCount").innerText = count;

    }

    // View cart
    function viewCart() {

        let cartItems = document.getElementById("cartItems");
        let total = 0;

        cartItems.innerHTML = "";

        cart.forEach((item, index) => {

            let subtotal = item.price * item.quantity;
            total += subtotal;

            cartItems.innerHTML += `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${item.name}</strong><br>
                        ₹${item.price} × ${item.quantity}
                    </div>
                    <button class="btn btn-sm btn-danger"
                        onclick="removeItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </li>
            `;

        });

        document.getElementById("cartTotal").innerText = total;

        new bootstrap.Modal(
            document.getElementById("cartModal")
        ).show();

    }

    // Remove item
    function removeItem(index) {
        cart.splice(index, 1);
        updateCart();
        viewCart();
    }

    // Search products
    function searchProducts() {

        let search = document.getElementById("searchInput")
            .value.toLowerCase();

        let products = document.querySelectorAll(".product-item");

        products.forEach(product => {

            let name = product.innerText.toLowerCase();

            product.style.display =
                name.includes(search) ? "" : "none";

        });

    }

    // Checkout
    function checkout() {

        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        alert("Thank you for shopping with ShopEasy!");

        cart = [];
        updateCart();

        bootstrap.Modal.getInstance(
            document.getElementById("cartModal")
        ).hide();

    }

</script>

</body>
</html>
