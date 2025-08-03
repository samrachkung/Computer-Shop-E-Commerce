@extends('frontend.layout.master')
@section('title', 'Home')
@section('content')

    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://www.asus.com/WebsitesBanner/global/banners/t9ygtye7iprqw6ei/t9ygtye7iprqw6ei-0_0_desktop_0_2X.webp?webp"
                    class="d-block w-100" alt="Tech Deals" />
                <div class="carousel-caption d-none d-md-block">
                    <h2>Summer Sale!</h2>
                    <p>Up to 50% off on selected items</p>
                    <a href="{{url('shop')}}" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://www.asus.com/WebsitesBanner/global/banners/yas2olud0piay9ba/yas2olud0piay9ba-0_0_desktop_0_2X.jpg?webp"
                    class="d-block w-100" alt="New Arrivals" />
                <div class="carousel-caption d-none d-md-block">
                    <h2>New Arrivals</h2>
                    <p>Discover the latest tech gadgets</p>
                    <a href="{{url('shop')}}" class="btn btn-primary btn-lg">Explore</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://www.asus.com/WebsitesBanner/global/banners/sfm5vjl38txiaxuw/sfm5vjl38txiaxuw-0_0_desktop_0_2X.jpg?webp"
                    class="d-block w-100" alt="Free Shipping" />
                <div class="carousel-caption d-none d-md-block">
                    <h2>Free Shipping</h2>
                    <p>On all orders over $99</p>
                    <a href="{{url('shop')}}" class="btn btn-primary btn-lg">Learn More</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
    <!-- Discount Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Discount Products</h2>
                <a href="{{url('shop')}}" class="btn btn-outline-primary">View All</a>
            </div>
            <div class="row">
                <!-- Product 1 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-danger position-absolute badge-position">30% OFF</span>
                        <img src="https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/black/non-touch/gray-black-1-zone-coral-kb/notebook-g15-5530-nt-coral-black-gallery-1.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4280&hei=3108&qlt=100,1&resMode=sharp2&size=4280,3108&chrss=full&imwidth=5000"
                            class="card-img-top product-img" alt="Gaming Laptop" />
                        <div class="card-body">
                            <h5 class="card-title">Dell G15 Gaming Laptop</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="far fa-star rating-stars"></i>
                                <span class="text-muted">(4.0)</span>
                            </div>
                            <p class="card-text">
                                <del class="text-muted">$1,299.99</del>
                                <span class="text-success fw-bold">$899.99</span>
                            </p>
                            <p class="card-text text-muted small">Dell | Laptops</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="1">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="1">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-danger position-absolute badge-position">33% OFF</span>
                        <img src="https://hp.widen.net/content/ejeqsr64c0/jpeg/ejeqsr64c0.jpg?w=1500&dpi=300"
                            class="card-img-top product-img" alt="Desktop Computer" />
                        <div class="card-body">
                            <h5 class="card-title">HP Pavilion Desktop</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star-half-alt rating-stars"></i>
                                <span class="text-muted">(4.5)</span>
                            </div>
                            <p class="card-text">
                                <del class="text-muted">$799.99</del>
                                <span class="text-success fw-bold">$529.99</span>
                            </p>
                            <p class="card-text text-muted small">HP | Computers</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="2">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="2">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-danger position-absolute badge-position">20% OFF</span>
                        <img src="https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/desktops/alienware-desktops/alienware-aurora-r13/media-gallery/alienware-aurora-r13-dark-side-of-the-moon-bk-solid-panel-no-front-ambient-lighting/desktop_alienware_aurora_r13_bk_solid_gallery_1.psd?fmt=png-alpha&pscan=auto&scl=1&wid=2826&hei=3729&qlt=100,1&resMode=sharp2&size=2826,3729&chrss=full&imwidth=5000"
                            class="card-img-top product-img" alt="Gaming Desktop" />
                        <div class="card-body">
                            <h5 class="card-title">Alienware Aurora R13</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <span class="text-muted">(5.0)</span>
                            </div>
                            <p class="card-text">
                                <del class="text-muted">$1,549.99</del>
                                <span class="text-success fw-bold">$1,099.99</span>
                            </p>
                            <p class="card-text text-muted small">Alienware | Computers</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="3">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="3">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-danger position-absolute badge-position">15% OFF</span>
                        <img src="https://s3.ap-southeast-1.amazonaws.com/uploads-store/uploads/all/9xw3H7uxebCsg507aDSVUpVi3vqsNR9oUiG00zGs.png"
                            class="card-img-top product-img" alt="Mini PC" />
                        <div class="card-body">
                            <h5 class="card-title"> MSI Thin 15 B13VE</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="far fa-star rating-stars"></i>
                                <span class="text-muted">(4.6)</span>
                            </div>
                            <p class="card-text">
                                <del class="text-muted">$889.99</del>
                                <span class="text-success fw-bold">$879.99</span>
                            </p>
                            <p class="card-text text-muted small">MSI | Computers</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="4">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="4">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- New Arrivals -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">New Arrivals</h2>
                <a href="{{url('shop')}}" class="btn btn-outline-primary">View All</a>
            </div>
            <div class="row">
                <!-- Product 5 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-success position-absolute badge-position">NEW</span>
                        <img src="https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g16-7630/media-gallery/white/notebook-g16-7630-nt-white-gallery-1.psd?fmt=png-alpha&pscan=auto&scl=1&hei=402&wid=536&qlt=100,1&resMode=sharp2&size=536,402&chrss=full"
                            class="card-img-top product-img" alt="MacBook Pro" />
                        <div class="card-body">
                            <h5 class="card-title">Dell G16 </h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star-half-alt rating-stars"></i>
                                <span class="text-muted">(3.9)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$1,999.00</p>
                            <p class="card-text text-muted small"> DELL | Laptops</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="5">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="5">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-success position-absolute badge-position">NEW</span>
                        <img src="https://dlcdnwebimgs.asus.com/gain/4EF58E53-1C62-44B8-8163-A6A2F4C5BC11/w1000/h732"
                            class="card-img-top product-img" alt="RTX 4090" />
                        <div class="card-body">
                            <h5 class="card-title">Asus ROG Zephyrus G14 (2025)</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <span class="text-muted">(4.7)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$1,999.99</p>
                            <p class="card-text text-muted small">ASUS | Laptops</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="6">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="6">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 7 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-success position-absolute badge-position">NEW</span>
                        <img src="https://asset.msi.com/resize/image/global/product/product_1710832427221ddfe311d964a72524b062853b9cf6.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png"
                            class="card-img-top product-img" alt="UltraWide Monitor" />
                        <div class="card-body">
                            <h5 class="card-title">MSI Cyborg 15 (2025)</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="far fa-star rating-stars"></i>
                                <span class="text-muted">(3.9)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$999.00</p>
                            <p class="card-text text-muted small">MSI | Laptops</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="7">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="7">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 8 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-success position-absolute badge-position">NEW</span>
                        <img src="https://m.media-amazon.com/images/I/712dp0yAydL._AC_SL1500_.jpg"
                            class="card-img-top product-img" alt="Wireless Earbuds" />
                        <div class="card-body">
                            <h5 class="card-title">acBook Air 13-inch Laptop with M4 chip</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star-half-alt rating-stars"></i>
                                <span class="text-muted">(4.5)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$799.99</p>
                            <p class="card-text text-muted small">Apple | Laptops</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="8">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="8">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bestsellers -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Bestsellers</h2>
                <a href="{{url('shop')}}" class="btn btn-outline-primary">View All</a>
            </div>
            <div class="row">
                <!-- Product 9 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-warning position-absolute badge-position">BESTSELLER</span>
                        <img src="https://m.media-amazon.com/images/I/61ni3t1ryQL._AC_SL1500_.jpg"
                            class="card-img-top product-img" alt="Wireless Mouse" />
                        <div class="card-body">
                            <h5 class="card-title">Logitech MX Master 3S</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <span class="text-muted">(5.0)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$99.99</p>
                            <p class="card-text text-muted small">Logitech | Accessories</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="9">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="9">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 10 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-warning position-absolute badge-position">BESTSELLER</span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTXUtfCZsH6NVhH0Flp5T5XN0yLdjn4eLe-Ng&s"
                            class="card-img-top product-img" alt="SSD" />
                        <div class="card-body">
                            <h5 class="card-title">Samsung 980 Pro 1TB SSD</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star-half-alt rating-stars"></i>
                                <span class="text-muted">(4.5)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$89.99</p>
                            <p class="card-text text-muted small">Samsung | Components</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="10">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="10">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Repeat 2 more bestsellers from previous products -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-warning position-absolute badge-position">BESTSELLER</span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs9S9L48v7LjDNtDqH6rRdJsfngdCaye5UAA&s"
                            class="card-img-top product-img" alt="Mechanical Keyboard" />
                        <div class="card-body">
                            <h5 class="card-title">Logitech G Pro Mechanical Keyboard</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <span class="text-muted">(5.0)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$103.99</p>
                            <p class="card-text text-muted small">Logitech | Accessories</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="3">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="3">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        <span class="badge bg-warning position-absolute badge-position">BESTSELLER</span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQzJAfAv6xt9nzirMBhZZzA49tZq_YrgC3kcQ&s"
                            class="card-img-top product-img" alt="UltraWide Monitor" />
                        <div class="card-body">
                            <h5 class="card-title">LG 34" UltraWide Monitor</h5>
                            <div class="mb-2">
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="fas fa-star rating-stars"></i>
                                <i class="far fa-star rating-stars"></i>
                                <span class="text-muted">(4.0)</span>
                            </div>
                            <p class="card-text text-success fw-bold">$499.99</p>
                            <p class="card-text text-muted small">LG | Accessories</p>
                        </div>
                        <div class="card-footer bg-white">
                            <button class="btn btn-outline-primary btn-sm view-details" data-id="7">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-primary btn-sm float-end add-to-cart" data-id="7">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section (same as before) -->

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
                                id="modalProductImage" />
                            <div class="d-flex justify-content-center gap-2">
                                <img src="" alt="Thumbnail 1" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="0" />
                                <img src="" alt="Thumbnail 2" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="1" />
                                <img src="" alt="Thumbnail 3" class="img-thumbnail product-thumbnail"
                                    width="60" data-index="2" />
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

                            <hr />

                            <div id="modalProductDescription" class="mb-3"></div>

                            <div class="mb-3">
                                <label class="form-label">Quantity:</label>
                                <div class="input-group" style="width: 150px">
                                    <button class="btn btn-outline-secondary" type="button" id="quantityDecrement">
                                        -
                                    </button>
                                    <input type="number" class="form-control quantity-input" value="1"
                                        min="1" id="productQuantity" />
                                    <button class="btn btn-outline-secondary" type="button" id="quantityIncrement">
                                        +
                                    </button>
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
                                        data-bs-target="#specs" type="button" role="tab">
                                        Specifications
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab"
                                        data-bs-target="#reviews" type="button" role="tab">
                                        Reviews
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="shipping-tab" data-bs-toggle="tab"
                                        data-bs-target="#shipping" type="button" role="tab">
                                        Shipping
                                    </button>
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
                                            <p>
                                                No reviews yet. Be the first to review this product!
                                            </p>
                                            <button class="btn btn-sm btn-outline-primary">
                                                Write a Review
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="shipping" role="tabpanel">
                                    <p>
                                        Free shipping on all orders over $50. Estimated delivery
                                        time: 2-5 business days.
                                    </p>
                                    <p>
                                        International shipping available with additional charges.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
