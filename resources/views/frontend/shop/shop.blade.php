@extends('frontend.layout.master')
@section('title', 'Shop')
@section('content')
    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            height: 200px;
            object-fit: contain;
            padding: 20px;
        }

        .modal-product-img {
            max-height: 300px;
            object-fit: contain;
            margin: 0 auto;
            display: block;
        }

        .badge-position {
            top: 10px;
            right: 10px;
        }

        .list-view .product-card {
            flex-direction: row !important;
        }

        .list-view .product-img {
            width: 200px;
            height: 200px;
        }

        .quantity-input {
            width: 70px;
            text-align: center;
        }

        .rating-stars {
            color: #ffc107;
        }

        .product-details-tabs .nav-link.active {
            border-bottom: 3px solid #0d6efd;
            font-weight: 600;
        }
    </style>

    <!-- Page Header -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4">Shop</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white">Shop</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-decoration-none">Laptops (3)</a></li>
                            <li><a href="#" class="text-decoration-none">Desktops (0)</a></li>
                            <li><a href="#" class="text-decoration-none">Components (3)</a></li>
                            <li><a href="#" class="text-decoration-none">Accessories (4)</a></li>
                            <li><a href="#" class="text-decoration-none">Software (0)</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Price Range</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="priceRange" class="form-label">Max Price: $<span id="priceValue">2000</span></label>
                            <input type="range" class="form-range" min="0" max="5000" step="100"
                                id="priceRange" value="2000">
                        </div>
                        <button class="btn btn-primary w-100" id="applyPriceFilter">Apply</button>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Brands</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand1" checked>
                            <label class="form-check-label" for="brand1">Dell (1)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand2" checked>
                            <label class="form-check-label" for="brand2">Sony (1)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand3" checked>
                            <label class="form-check-label" for="brand3">Logitech (2)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand4" checked>
                            <label class="form-check-label" for="brand4">Samsung (2)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand5" checked>
                            <label class="form-check-label" for="brand5">Apple (2)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand6" checked>
                            <label class="form-check-label" for="brand6">NVIDIA (1)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand7" checked>
                            <label class="form-check-label" for="brand7">LG (1)</label>
                        </div>
                        <button class="btn btn-primary w-100 mt-2" id="applyBrandFilter">Apply</button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Ratings</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rating5">
                            <label class="form-check-label" for="rating5">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i> (3)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rating4">
                            <label class="form-check-label" for="rating4">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i> (4)
                            </label>
                        </div>
                        <button class="btn btn-primary w-100 mt-2" id="applyRatingFilter">Apply</button>
                    </div>
                </div>
            </div>

            <!-- Product Listing -->
            <div class="col-md-9">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h2>All Products</h2>
                        <p class="text-muted mb-0">Showing <span id="showingCount">10</span> of <span
                                id="totalCount">10</span> products</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="dropdown d-inline-block me-2">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown"
                                data-bs-toggle="dropdown">
                                Sort by: Featured
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-sort="featured">Featured</a></li>
                                <li><a class="dropdown-item" href="#" data-sort="price-low">Price: Low to High</a>
                                </li>
                                <li><a class="dropdown-item" href="#" data-sort="price-high">Price: High to Low</a>
                                </li>
                                <li><a class="dropdown-item" href="#" data-sort="rating">Customer Reviews</a></li>
                                <li><a class="dropdown-item" href="#" data-sort="newest">Newest Arrivals</a></li>
                            </ul>
                        </div>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary active" id="gridView"><i
                                    class="fas fa-th"></i></button>
                            <button type="button" class="btn btn-outline-secondary" id="listView"><i
                                    class="fas fa-list"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row" id="productGrid">
                    <!-- Product cards will be dynamically loaded here -->
                </div>

                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalTitle">Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="" alt="Product Image" class="img-fluid rounded modal-product-img mb-3"
                                id="modalProductImage">
                            <div class="d-flex justify-content-center gap-2">
                                <img src="" alt="Thumbnail 1" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="0">
                                <img src="" alt="Thumbnail 2" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="1">
                                <img src="" alt="Thumbnail 3" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="2">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h3 id="modalProductName"></h3>
                                    <div class="mb-2" id="modalProductRating"></div>
                                    <div class="text-muted mb-2" id="modalProductBrandCategory"></div>
                                </div>
                                <div class="text-end">
                                    <h4 class="text-success mb-0" id="modalProductPrice"></h4>
                                    <small class="text-muted" id="modalProductOriginalPrice"></small>
                                    <div class="mt-2">
                                        <span class="badge bg-success" id="modalProductStock"></span>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div id="modalProductDescription" class="mb-3"></div>

                            <div class="mb-3">
                                <label class="form-label">Quantity:</label>
                                <div class="input-group" style="width: 150px;">
                                    <button class="btn btn-outline-secondary" type="button"
                                        id="quantityDecrement">-</button>
                                    <input type="number" class="form-control quantity-input" value="1"
                                        min="1" id="productQuantity">
                                    <button class="btn btn-outline-secondary" type="button"
                                        id="quantityIncrement">+</button>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mb-4">
                                <button class="btn btn-primary flex-grow-1" id="modalAddToCart">
                                    <i class="fas fa-cart-plus me-2"></i> Add to Cart
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>

                            <ul class="nav nav-tabs product-details-tabs" id="productDetailsTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="specs-tab" data-bs-toggle="tab"
                                        data-bs-target="#specs" type="button" role="tab">Specifications</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab"
                                        data-bs-target="#reviews" type="button" role="tab">Reviews</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="shipping-tab" data-bs-toggle="tab"
                                        data-bs-target="#shipping" type="button" role="tab">Shipping</button>
                                </li>
                            </ul>
                            <div class="tab-content p-3 border border-top-0 rounded-bottom" id="productDetailsContent">
                                <div class="tab-pane fade show active" id="specs" role="tabpanel">
                                    <table class="table table-sm">
                                        <tbody id="productSpecs">
                                            <!-- Specifications will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane fade" id="reviews" role="tabpanel">
                                    <div id="productReviews">
                                        <!-- Reviews will be loaded here -->
                                        <div class="text-center py-4">
                                            <p>No reviews yet. Be the first to review this product!</p>
                                            <button class="btn btn-sm btn-outline-primary">Write a Review</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="shipping" role="tabpanel">
                                    <p>Free shipping on all orders over $50. Estimated delivery time: 2-5 business days.</p>
                                    <p>International shipping available with additional charges.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>
    <script>
        // Sample product data with additional details for modal
        const products = [{
                id: 1,
                name: "Dell G15 Gaming Laptop",
                price: 899.99,
                originalPrice: 1299.99,
                category: "Laptops",
                brand: "Dell",
                image: "data:image/jpeg;base64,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",
                additionalImages: [
                    "data:image/jpeg;base64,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",
                    "data:image/jpeg;base64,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",
                    "data:image/jpeg;base64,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"
                ],
                rating: 4,
                stock: 15,
                discount: 30,
                description: "The Dell G15 Gaming Laptop delivers powerful performance with its Intel Core i7 processor and NVIDIA GeForce RTX graphics.",
                specs: {
                    "Processor": "Intel Core i7-11800H",
                    "Graphics": "NVIDIA GeForce RTX 3060",
                    "RAM": "16GB DDR4",
                    "Storage": "512GB NVMe SSD",
                    "Display": "15.6\" FHD 165Hz",
                    "OS": "Windows 11 Home"
                }
            },
            {
                id: 2,
                name: "Dell XPS 13",
                price: 999.99,
                originalPrice: 1199.99,
                category: "Laptops",
                brand: "Dell",
                image: "https://rootitsupport.com/userfiles/plus_9320-4.png",
                additionalImages: ["https://rootitsupport.com/userfiles/plus_9320-4.png",
                    "https://rootitsupport.com/userfiles/plus_9320-4.png",
                    "https://rootitsupport.com/userfiles/plus_9320-4.png"
                ],
                rating: 4.5,
                stock: 12,
                discount: 17,
                description: "The Dell XPS 13 features an infinity-edge display, powerful performance, and premium design.",
                specs: {
                    "Processor": "Intel Core i7-1165G7",
                    "Graphics": "Intel Iris Xe",
                    "RAM": "16GB DDR4",
                    "Storage": "512GB SSD",
                    "Display": "13.4\" FHD+",
                    "OS": "Windows 11 Pro"
                }
            },
            {
                id: 3,
                name: "MacBook Pro 14\" M1 Pro",
                price: 1999.00,
                category: "Laptops",
                brand: "Apple",
                image: "https://supertechnology.co.uk/cdn/shop/files/CopyofUnnamedDesign_3_d6d27325-a815-4fdb-b627-1a5aaa67f6c2.jpg?v=1691488675",
                additionalImages: [
                    "https://supertechnology.co.uk/cdn/shop/files/CopyofUnnamedDesign_3_d6d27325-a815-4fdb-b627-1a5aaa67f6c2.jpg?v=1691488675",
                    "https://supertechnology.co.uk/cdn/shop/files/CopyofUnnamedDesign_3_d6d27325-a815-4fdb-b627-1a5aaa67f6c2.jpg?v=1691488675",
                    "https://supertechnology.co.uk/cdn/shop/files/CopyofUnnamedDesign_3_d6d27325-a815-4fdb-b627-1a5aaa67f6c2.jpg?v=1691488675"
                ],
                rating: 4.8,
                stock: 8,
                isNew: true,
                description: "Apple MacBook Pro with M1 Pro chip features a stunning Liquid Retina XDR display and pro performance.",
                specs: {
                    "Processor": "Apple M1 Pro",
                    "RAM": "16GB Unified",
                    "Storage": "512GB SSD",
                    "Display": "14.2\" Liquid Retina XDR",
                    "OS": "macOS Monterey"
                }
            },
            {
                id: 4,
                name: "MacBook Air M2",
                price: 1199.00,
                originalPrice: 1299.00,
                category: "Laptops",
                brand: "Apple",
                image: "https://istore.ph/cdn/shop/products/MacBook_Air_M2_Midnight_PDP_Image_Position-1__ROSA.jpg?v=1657016045",
                additionalImages: [
                    "https://istore.ph/cdn/shop/products/MacBook_Air_M2_Midnight_PDP_Image_Position-1__ROSA.jpg?v=1657016045",
                    "https://istore.ph/cdn/shop/products/MacBook_Air_M2_Midnight_PDP_Image_Position-1__ROSA.jpg?v=1657016045",
                    "https://istore.ph/cdn/shop/products/MacBook_Air_M2_Midnight_PDP_Image_Position-1__ROSA.jpg?v=1657016045"
                ],
                rating: 4.7,
                stock: 10,
                discount: 8,
                description: "Apple MacBook Air M2 features a stunning Retina display, powerful M2 chip, and all-day battery life.",
                specs: {
                    "Processor": "Apple M2",
                    "RAM": "8GB Unified",
                    "Storage": "256GB SSD",
                    "Display": "13.6\" Retina",
                    "OS": "macOS Ventura"
                }
            },
            {
                id: 5,
                name: "HP Spectre x360",
                price: 1299.99,
                category: "Laptops",
                brand: "HP",
                image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbIk68WNZS5tkaWCz_IxLYzvuFnzmUcaWDrw&s",
                additionalImages: [
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbIk68WNZS5tkaWCz_IxLYzvuFnzmUcaWDrw&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbIk68WNZS5tkaWCz_IxLYzvuFnzmUcaWDrw&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbIk68WNZS5tkaWCz_IxLYzvuFnzmUcaWDrw&s"
                ],
                rating: 4.6,
                stock: 7,
                isBestseller: true,
                description: "HP Spectre x360 is a premium convertible laptop with stunning design and powerful performance.",
                specs: {
                    "Processor": "Intel Core i7-1165G7",
                    "Graphics": "Intel Iris Xe",
                    "RAM": "16GB DDR4",
                    "Storage": "1TB SSD",
                    "Display": "13.5\" 3K2K OLED",
                    "OS": "Windows 11 Home"
                }
            },
            {
                id: 6,
                name: "HP Envy 15",
                price: 1099.99,
                originalPrice: 1299.99,
                category: "Laptops",
                brand: "HP",
                image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTK33PbCFAztH5COnaBj8Pd4L8VU8tAdu1dVA&s",
                additionalImages: [
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTK33PbCFAztH5COnaBj8Pd4L8VU8tAdu1dVA&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTK33PbCFAztH5COnaBj8Pd4L8VU8tAdu1dVA&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTK33PbCFAztH5COnaBj8Pd4L8VU8tAdu1dVA&s"
                ],
                rating: 4.4,
                stock: 9,
                discount: 15,
                description: "HP Envy 15 offers powerful performance and stunning visuals in a sleek aluminum design.",
                specs: {
                    "Processor": "Intel Core i7-10750H",
                    "Graphics": "NVIDIA GeForce RTX 2060",
                    "RAM": "16GB DDR4",
                    "Storage": "512GB SSD",
                    "Display": "15.6\" 4K UHD",
                    "OS": "Windows 11 Home"
                }
            },
            {
                id: 7,
                name: "Lenovo ThinkPad X1 Carbon",
                price: 1499.99,
                category: "Laptops",
                brand: "Lenovo",
                image: "https://p3-ofp.static.pub/ShareResource/na/products/thinkpad/400x300/lenovo-thinkpad-t16-black-01.png",
                additionalImages: [
                    "https://p3-ofp.static.pub/ShareResource/na/products/thinkpad/400x300/lenovo-thinkpad-t16-black-01.png",
                    "https://p3-ofp.static.pub/ShareResource/na/products/thinkpad/400x300/lenovo-thinkpad-t16-black-01.png",
                    "https://p3-ofp.static.pub/ShareResource/na/products/thinkpad/400x300/lenovo-thinkpad-t16-black-01.png"
                ],
                rating: 4.7,
                stock: 6,
                description: "Lenovo ThinkPad X1 Carbon is an ultra-light business laptop with military-grade durability.",
                specs: {
                    "Processor": "Intel Core i7-1165G7",
                    "RAM": "16GB LPDDR4",
                    "Storage": "512GB SSD",
                    "Display": "14\" WUXGA",
                    "OS": "Windows 11 Pro"
                }
            },
            {
                id: 8,
                name: "Lenovo Legion 5 Pro",
                price: 1399.99,
                originalPrice: 1599.99,
                category: "Laptops",
                brand: "Lenovo",
                image: "https://p3-ofp.static.pub//fes/cms/2024/09/12/elsxf6rwrtxudesy107rsj88cg0qhx499173.png",
                additionalImages: [
                    "https://p3-ofp.static.pub//fes/cms/2024/09/12/elsxf6rwrtxudesy107rsj88cg0qhx499173.png",
                    "https://p3-ofp.static.pub//fes/cms/2024/09/12/elsxf6rwrtxudesy107rsj88cg0qhx499173.png",
                    "https://p3-ofp.static.pub//fes/cms/2024/09/12/elsxf6rwrtxudesy107rsj88cg0qhx499173.png"
                ],
                rating: 4.5,
                stock: 11,
                discount: 13,
                description: "Lenovo Legion 5 Pro gaming laptop features AMD Ryzen processors and NVIDIA RTX graphics.",
                specs: {
                    "Processor": "AMD Ryzen 7 5800H",
                    "Graphics": "NVIDIA RTX 3070",
                    "RAM": "16GB DDR4",
                    "Storage": "1TB SSD",
                    "Display": "16\" WQXGA 165Hz",
                    "OS": "Windows 11 Home"
                }
            },
            {
                id: 9,
                name: "Asus ROG Zephyrus G14",
                price: 1299.99,
                category: "Laptops",
                brand: "Asus",
                image: "https://i5.walmartimages.com/seo/ASUS-ROG-Zephyrus-G14-GA401IV-XS96-Ryzen-9-4900HS-3-GHz-Win-10-Pro-16-GB-RAM-1-TB-SSD-NVMe-14-2560-x-1440-WQHD-GF-RTX-2060-Bluetooth-Wi-Fi-eclipse-gr_0df577e1-838f-4201-b975-cd2e72d38038.b56b39679cc21ad12cc2163b3d307f8a.jpeg",
                additionalImages: [
                    "https://i5.walmartimages.com/seo/ASUS-ROG-Zephyrus-G14-GA401IV-XS96-Ryzen-9-4900HS-3-GHz-Win-10-Pro-16-GB-RAM-1-TB-SSD-NVMe-14-2560-x-1440-WQHD-GF-RTX-2060-Bluetooth-Wi-Fi-eclipse-gr_0df577e1-838f-4201-b975-cd2e72d38038.b56b39679cc21ad12cc2163b3d307f8a.jpeg",
                    "https://i5.walmartimages.com/seo/ASUS-ROG-Zephyrus-G14-GA401IV-XS96-Ryzen-9-4900HS-3-GHz-Win-10-Pro-16-GB-RAM-1-TB-SSD-NVMe-14-2560-x-1440-WQHD-GF-RTX-2060-Bluetooth-Wi-Fi-eclipse-gr_0df577e1-838f-4201-b975-cd2e72d38038.b56b39679cc21ad12cc2163b3d307f8a.jpeg",
                    "https://i5.walmartimages.com/seo/ASUS-ROG-Zephyrus-G14-GA401IV-XS96-Ryzen-9-4900HS-3-GHz-Win-10-Pro-16-GB-RAM-1-TB-SSD-NVMe-14-2560-x-1440-WQHD-GF-RTX-2060-Bluetooth-Wi-Fi-eclipse-gr_0df577e1-838f-4201-b975-cd2e72d38038.b56b39679cc21ad12cc2163b3d307f8a.jpeg"
                ],
                rating: 4.6,
                stock: 5,
                isNew: true,
                description: "Asus ROG Zephyrus G14 is a powerful gaming laptop with AMD Ryzen 9 processor and RTX graphics.",
                specs: {
                    "Processor": "AMD Ryzen 9 5900HS",
                    "Graphics": "NVIDIA RTX 3060",
                    "RAM": "16GB DDR4",
                    "Storage": "1TB SSD",
                    "Display": "14\" QHD 120Hz",
                    "OS": "Windows 11 Home"
                }
            },
            {
                id: 10,
                name: "Asus ZenBook 13",
                price: 899.99,
                originalPrice: 999.99,
                category: "Laptops",
                brand: "Asus",
                image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJ00SNd3jNNzAv1gPImc4Ka4Z76TJVfCdblQ&s",
                additionalImages: [
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJ00SNd3jNNzAv1gPImc4Ka4Z76TJVfCdblQ&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJ00SNd3jNNzAv1gPImc4Ka4Z76TJVfCdblQ&s",
                    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJ00SNd3jNNzAv1gPImc4Ka4Z76TJVfCdblQ&s"
                ],
                rating: 4.3,
                stock: 14,
                discount: 10,
                description: "Asus ZenBook 13 is an ultra-slim laptop with powerful performance and all-day battery life.",
                specs: {
                    "Processor": "Intel Core i7-1165G7",
                    "RAM": "16GB LPDDR4",
                    "Storage": "512GB SSD",
                    "Display": "13.3\" FHD",
                    "OS": "Windows 11 Home"
                }
            }
        ];
        // Function to render products
        function renderProducts(productsToRender) {
            const productGrid = document.getElementById('productGrid');
            productGrid.innerHTML = '';

            productsToRender.forEach(product => {
                const productCard = `
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 product-card">
                            ${product.discount ? `<span class="badge bg-danger position-absolute badge-position">${product.discount}% OFF</span>` : ''}
                            ${product.isNew ? `<span class="badge bg-success position-absolute badge-position">NEW</span>` : ''}
                            ${product.isBestseller ? `<span class="badge bg-warning position-absolute badge-position">BESTSELLER</span>` : ''}
                            <img src="${product.image}" class="card-img-top product-img" alt="${product.name}">
                            <div class="card-body">
                                <h5 class="card-title">${product.name}</h5>
                                <div class="mb-2">
                                    ${renderRating(product.rating)}
                                    <span class="text-muted">(${product.rating.toFixed(1)})</span>
                                </div>
                                ${product.originalPrice ? `<p class="card-text"><del class="text-muted">$${product.originalPrice.toFixed(2)}</del> <span class="text-success fw-bold">$${product.price.toFixed(2)}</span></p>` : `<p class="card-text text-success fw-bold">$${product.price.toFixed(2)}</p>`}
                                <p class="card-text text-muted small">${product.brand} | ${product.category}</p>
                                <p class="card-text ${product.stock > 0 ? 'text-success' : 'text-danger'}">
                                    ${product.stock > 0 ? 'In Stock' : 'Out of Stock'}
                                </p>
                            </div>
                            <div class="card-footer bg-white">
                                <button class="btn btn-outline-primary btn-sm view-details" data-id="${product.id}">
                                    <i class="fas fa-eye"></i> View Details
                                </button>
                                <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="${product.id}" ${product.stock <= 0 ? 'disabled' : ''}>
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                productGrid.innerHTML += productCard;
            });

            // Add event listeners to View Details buttons
            document.querySelectorAll('.view-details').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    showProductModal(productId);
                });
            });

            // Add event listeners to Add to Cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    addToCart(productId, 1);
                });
            });

            // Update showing count
            document.getElementById('showingCount').textContent = productsToRender.length;
        }

        // Function to show product modal
        function showProductModal(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            const modal = new bootstrap.Modal(document.getElementById('productModal'));
            const modalTitle = document.getElementById('productModalTitle');
            const modalImage = document.getElementById('modalProductImage');
            const modalName = document.getElementById('modalProductName');
            const modalRating = document.getElementById('modalProductRating');
            const modalBrandCategory = document.getElementById('modalProductBrandCategory');
            const modalPrice = document.getElementById('modalProductPrice');
            const modalOriginalPrice = document.getElementById('modalProductOriginalPrice');
            const modalStock = document.getElementById('modalProductStock');
            const modalDescription = document.getElementById('modalProductDescription');
            const modalSpecs = document.getElementById('productSpecs');
            const modalAddToCart = document.getElementById('modalAddToCart');

            // Set modal content
            modalTitle.textContent = product.name;
            modalImage.src = product.image;
            modalName.textContent = product.name;
            modalRating.innerHTML = renderRating(product.rating) +
                ` <span class="text-muted">(${product.rating.toFixed(1)})</span>`;
            modalBrandCategory.textContent = `${product.brand} | ${product.category}`;
            modalPrice.textContent = `$${product.price.toFixed(2)}`;

            if (product.originalPrice) {
                modalOriginalPrice.innerHTML = `<del class="text-muted">$${product.originalPrice.toFixed(2)}</del>`;
            } else {
                modalOriginalPrice.innerHTML = '';
            }

            modalStock.textContent = product.stock > 0 ? `In Stock (${product.stock} available)` : 'Out of Stock';
            modalStock.className = `badge ${product.stock > 0 ? 'bg-success' : 'bg-danger'}`;
            modalDescription.textContent = product.description;

            // Set product specs
            modalSpecs.innerHTML = '';
            for (const [key, value] of Object.entries(product.specs)) {
                modalSpecs.innerHTML += `
                    <tr>
                        <th scope="row" class="text-muted">${key}</th>
                        <td>${value}</td>
                    </tr>
                `;
            }

            // Set thumbnail images
            document.querySelectorAll('.product-thumbnail').forEach((thumb, index) => {
                if (product.additionalImages && product.additionalImages[index]) {
                    thumb.src = product.additionalImages[index];
                    thumb.style.display = 'block';
                    thumb.addEventListener('click', () => {
                        modalImage.src = product.additionalImages[index];
                    });
                } else {
                    thumb.style.display = 'none';
                }
            });

            // Set add to cart button
            modalAddToCart.setAttribute('data-id', product.id);
            modalAddToCart.disabled = product.stock <= 0;

            // Show modal
            modal.show();
        }

        // Function to render star rating
        function renderRating(rating) {
            let stars = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;

            for (let i = 0; i < 5; i++) {
                if (i < fullStars) {
                    stars += '<i class="fas fa-star rating-stars"></i>';
                } else if (i === fullStars && hasHalfStar) {
                    stars += '<i class="fas fa-star-half-alt rating-stars"></i>';
                } else {
                    stars += '<i class="far fa-star rating-stars"></i>';
                }
            }

            return stars;
        }

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function addToCart(productId, quantity = 1) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                if (existingItem.quantity + quantity <= product.stock) {
                    existingItem.quantity += quantity;
                } else {
                    alert('Cannot add more than available stock');
                    return;
                }
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: quantity
                });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();

            // Show success message
            const toast = new bootstrap.Toast(document.createElement('div'));
            toast._element.className =
                'toast align-items-center text-white bg-success border-0 position-fixed bottom-0 end-0 m-3';
            toast._element.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        ${quantity > 1 ? `${quantity} x ${product.name} added to cart!` : `${product.name} added to cart!`}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            document.body.appendChild(toast._element);
            toast.show();

            // Remove toast after animation
            setTimeout(() => {
                toast._element.remove();
            }, 3000);
        }

        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.querySelectorAll('.cart-count').forEach(el => {
                el.textContent = count;
            });
        }

        // Filter functionality
        function applyFilters() {
            const maxPrice = parseInt(document.getElementById('priceRange').value);
            const selectedBrands = Array.from(document.querySelectorAll('input[id^="brand"]:checked')).map(el => el
                .nextElementSibling.textContent.split(' ')[0]);
            const minRating = document.getElementById('rating5').checked ? 5 : document.getElementById('rating4').checked ?
                4 : 0;

            let filteredProducts = [...products];

            // Apply price filter
            filteredProducts = filteredProducts.filter(product => product.price <= maxPrice);

            // Apply brand filter
            if (selectedBrands.length > 0) {
                filteredProducts = filteredProducts.filter(product => selectedBrands.includes(product.brand));
            }

            // Apply rating filter
            if (minRating > 0) {
                filteredProducts = filteredProducts.filter(product => product.rating >= minRating);
            }

            renderProducts(filteredProducts);
        }

        // Sort functionality
        function sortProducts(sortType) {
            let sortedProducts = [...products];

            switch (sortType) {
                case 'price-low':
                    sortedProducts.sort((a, b) => a.price - b.price);
                    break;
                case 'price-high':
                    sortedProducts.sort((a, b) => b.price - a.price);
                    break;
                case 'rating':
                    sortedProducts.sort((a, b) => b.rating - a.rating);
                    break;
                case 'newest':
                    // Assuming newer products have higher IDs
                    sortedProducts.sort((a, b) => b.id - a.id);
                    break;
                default:
                    // Default sorting (featured)
                    break;
            }

            renderProducts(sortedProducts);
        }

        // View toggle functionality
        function toggleView(viewType) {
            const productGrid = document.getElementById('productGrid');

            if (viewType === 'list') {
                productGrid.classList.add('list-view');
                productGrid.classList.remove('row');
                document.getElementById('gridView').classList.remove('active');
                document.getElementById('listView').classList.add('active');
            } else {
                productGrid.classList.remove('list-view');
                productGrid.classList.add('row');
                document.getElementById('gridView').classList.add('active');
                document.getElementById('listView').classList.remove('active');
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Render all products initially
            renderProducts(products);
            updateCartCount();

            // Price range slider
            const priceRange = document.getElementById('priceRange');
            const priceValue = document.getElementById('priceValue');

            priceRange.addEventListener('input', function() {
                priceValue.textContent = this.value;
            });

            // Filter buttons
            document.getElementById('applyPriceFilter').addEventListener('click', applyFilters);
            document.getElementById('applyBrandFilter').addEventListener('click', applyFilters);
            document.getElementById('applyRatingFilter').addEventListener('click', applyFilters);

            // Sort dropdown
            document.querySelectorAll('[data-sort]').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    sortProducts(this.getAttribute('data-sort'));
                    document.getElementById('sortDropdown').textContent =
                        `Sort by: ${this.textContent}`;
                });
            });

            // View toggle buttons
            document.getElementById('gridView').addEventListener('click', () => toggleView('grid'));
            document.getElementById('listView').addEventListener('click', () => toggleView('list'));

            // Quantity controls in modal
            document.getElementById('quantityIncrement').addEventListener('click', function() {
                const quantityInput = document.getElementById('productQuantity');
                quantityInput.value = parseInt(quantityInput.value) + 1;
            });

            document.getElementById('quantityDecrement').addEventListener('click', function() {
                const quantityInput = document.getElementById('productQuantity');
                if (parseInt(quantityInput.value) > 1) {
                    quantityInput.value = parseInt(quantityInput.value) - 1;
                }
            });

            // Modal add to cart button
            document.getElementById('modalAddToCart').addEventListener('click', function() {
                const productId = parseInt(this.getAttribute('data-id'));
                const quantity = parseInt(document.getElementById('productQuantity').value);
                addToCart(productId, quantity);

                // Close modal after adding to cart
                bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
            });
        });
    </script>


@endsection
