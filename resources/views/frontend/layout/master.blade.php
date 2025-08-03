<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TechZone - Computer Store</title>
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('frontend/css/style.css')}}" />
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
      .badge-position {
        top: 10px;
        right: 10px;
      }
      .modal-product-img {
        max-height: 300px;
        object-fit: contain;
        margin: 0 auto;
        display: block;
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
      .toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1100;
      }
    </style>
  </head>
  <body>
    <!-- Navigation -->
    @include('frontend.layout.navbar')

    <!-- Hero Carousel -->
    @yield('content')

    <!-- Footer -->
         <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Computer Shop</h5>
                    <p>Your trusted computer hardware store with the best prices and quality products.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h5>Shop</h5>
                    <ul class="list-unstyled">
                        <li><a href="shop.html" class="text-white">Laptops</a></li>
                        <li><a href="shop.html" class="text-white">Desktops</a></li>
                        <li><a href="shop.html" class="text-white">Components</a></li>
                        <li><a href="shop.html" class="text-white">Accessories</a></li>
                        <li><a href="shop.html" class="text-white">Software</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h5>Help</h5>
                    <ul class="list-unstyled">
                        <li><a href="contact.html" class="text-white">Contact Us</a></li>
                        <li><a href="track-order.html" class="text-white">Track Order</a></li>
                        <li><a href="#" class="text-white">FAQs</a></li>
                        <li><a href="#" class="text-white">Returns</a></li>
                        <li><a href="#" class="text-white">Shipping</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get updates on new products and special offers.</p>
                    <form class="mb-3">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                    <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                    <p><i class="fas fa-envelope me-2"></i> info@computershop.com</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2023 samrach. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white me-3">Privacy Policy</a>
                    <a href="#" class="text-white me-3">Terms of Service</a>
                    <a href="#" class="text-white">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="{{asset('frontend/js/script.js')}}"></script>
    <script>
      // Sample product data with additional details for modal
      const products = [
        {
          id: 1,
          name: "Dell G15 Gaming Laptop",
          price: 899.99,
          originalPrice: 1299.99,
          category: "Laptops",
          brand: "Dell",
          image:
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/black/non-touch/gray-black-1-zone-coral-kb/notebook-g15-5530-nt-coral-black-gallery-1.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4280&hei=3108&qlt=100,1&resMode=sharp2&size=4280,3108&chrss=full&imwidth=5000",
          additionalImages: [
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/gray/non-touch/4-zone-rgb-kb/notebook-laptop-g15-5530-gray-gallery-4.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4165&hei=2887&qlt=100,1&resMode=sharp2&size=4165,2887&chrss=full&imwidth=5000",
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/black/non-touch/gray-black-1-zone-coral-kb/notebook-g15-5530-nt-coral-black-gallery-3.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4436&hei=3383&qlt=100,1&resMode=sharp2&size=4436,3383&chrss=full&imwidth=5000",
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/black/non-touch/1-zone-white-kb/notebook-g15-5530-nt-black-gallery-5.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4165&hei=2887&qlt=100,1&resMode=sharp2&size=4165,2887&chrss=full&imwidth=5000",
          ],
          rating: 4,
          stock: 15,
          discount: 30,
          description:
            "The Dell G15 Gaming Laptop delivers powerful performance with its Intel Core i7 processor and NVIDIA GeForce RTX graphics. Perfect for gamers and content creators alike.",
          specs: {
            Processor: "Intel Core i7-11800H",
            Graphics: "NVIDIA GeForce RTX 3060",
            RAM: "16GB DDR4",
            Storage: "512GB NVMe SSD",
            Display: '15.6" FHD 165Hz',
            OS: "Windows 11 Home",
          },
        },
        {
          id: 2,
          name: "HP Pavilion Desktop",
          price: 529.99,
          originalPrice: 7999.99,
          category: "Desktops",
          brand: "HP",
          image:
            "https://hp.widen.net/content/ejeqsr64c0/jpeg/ejeqsr64c0.jpg?w=1500&dpi=300",
          additionalImages: [
            "https://hp.widen.net/content/ejeqsr64c0/jpeg/ejeqsr64c0.jpg?w=1500&dpi=300",
            "https://hp.widen.net/content/ejeqsr64c0/jpeg/ejeqsr64c0.jpg?w=1500&dpi=300",
            "https://hp.widen.net/content/ejeqsr64c0/jpeg/ejeqsr64c0.jpg?w=1500&dpi=300",
          ],
          rating: 4.5,
          stock: 8,
          discount: 33,
          description:
            "HP Pavilion Desktop TP01-3025t, Windows 11 Home, Intel® Core™ i5, 8GB RAM, 512GB SSD, 1TB HDD, NVIDIA® GeForce RTX™ 3050, Wi-Fi 6, Bluetooth® 5.0, USB-C®, USB-A, HDMI, Ethernet, DVD-Writer, Multi-format SD card reader, HP Wired Keyboard and Mouse.",
          specs: {
            Processor: "Intel Core i7-12800H",
            Graphics: "NVIDIA GeForce RTX 3050",
            RAM: "16GB DDR4",
            Storage: "512GB NVMe SSD",
            OS: "Windows 11 Home",
          },
        },
         {
          id: 3,
          name: "Alienware Aurora R13 Gaming Desktop",
          price: 1099.99,
          originalPrice: 1549.99,
          category: "Desktops",
          brand: "Dell",
          image:
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/desktops/alienware-desktops/alienware-aurora-r13/media-gallery/alienware-aurora-r13-dark-side-of-the-moon-bk-solid-panel-no-front-ambient-lighting/desktop_alienware_aurora_r13_bk_solid_gallery_1.psd?fmt=png-alpha&pscan=auto&scl=1&wid=2826&hei=3729&qlt=100,1&resMode=sharp2&size=2826,3729&chrss=full&imwidth=5000",
          additionalImages: [
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/desktops/alienware-desktops/alienware-aurora-r13/media-gallery/alienware-aurora-r13-dark-side-of-the-moon-bk-solid-panel-no-front-ambient-lighting/desktop_alienware_aurora_r13_bk_solid_gallery_4.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4052&hei=4147&qlt=100,1&resMode=sharp2&size=4052,4147&chrss=full&imwidth=5000",
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/desktops/alienware-desktops/alienware-aurora-r13/media-gallery/mg-0014-alienware-aurora-r13-dark-side-of-the-moon-bk-clear-panel-liquid-cooled-liq-cooled/desktop_alienware_aurora_r13_bk_clear_liq_gallery_1.psd?fmt=png-alpha&pscan=auto&scl=1&wid=2403&hei=3935&qlt=100,1&resMode=sharp2&size=2403,3935&chrss=full&imwidth=5000",
            "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/desktops/alienware-desktops/alienware-aurora-r13/media-gallery/mg-0014-alienware-aurora-r13-dark-side-of-the-moon-bk-clear-panel-liquid-cooled-liq-cooled/desktop_alienware_aurora_r13_bk_clear_liq_gallery_3.psd?fmt=png-alpha&pscan=auto&scl=1&wid=4000&hei=4100&qlt=100,1&resMode=sharp2&size=4000,4100&chrss=full&imwidth=5000",
          ],
          rating: 4.5,
          stock: 10,
          discount: 29,
          description:
            "The Alienware Aurora R13 Gaming Desktop is designed for high-performance gaming with its Intel Core i9 processor and NVIDIA GeForce RTX graphics. It features customizable RGB lighting and advanced cooling solutions.",
          specs: {
            Processor: " Intel® Core™ i9-12900 (30 MB Cache, 16-Core, 2.40 GHz to 5.10 GHz)",
            Graphics: "NVIDIA® GeForce RTX™ 4060 Laptop GPU 6GB ",
            RAM: "32 GB, 2 x 16 GB, DDR5, 4800 MHz, dual-channel",
            Storage: "1 TB, M.2 2280, PCIe NVMe Gen4 x4, SSD",
            OS: "Windows 11 Home",
          },
        },
        {
          id: 4,
          name: "MSI Thin 15 B13VE Gaming Laptop",
          price: 889.99,
          originalPrice: 879.99,
          category: "Desktops",
          brand: "MSI",
          image:
            "https://s3.ap-southeast-1.amazonaws.com/uploads-store/uploads/all/9xw3H7uxebCsg507aDSVUpVi3vqsNR9oUiG00zGs.png",
          additionalImages: [
            "https://s3.ap-southeast-1.amazonaws.com/uploads-store/uploads/all/z6qnSxVyryBOYstmczxrf9QCHrELy0tkL94gL33P.png",
            "https://s3.ap-southeast-1.amazonaws.com/uploads-store/uploads/all/5z7q7mpMr86qRCGg5qttHg6EKuSZkqf4wyalLOND.png",
            "https://s3.ap-southeast-1.amazonaws.com/uploads-store/uploads/all/kEudlcl79nsUVQWqUMPixX3350BGx81WV2DZ04Cm.png",
          ],
          rating: 4.6,
          stock: 16,
          discount: 5,
          description:
            " MSI Thin 15 B13VE-2818KH Gray-Raptor Lake i7-13620H-8GB*2-1TBSSD-RTX4050-15.6",
          specs: {
            Processor: "  Intel® Core™i7-13620H (up to 4.90GHz,24M Cache, 10Cores)",
            Graphics: "NVIDIA® GeForce RTX™ 4050 Laptop GPU 6GB ",
            RAM: "16GB DDR4-3200 (2 Slots Max 64GB)",
            Storage: "1 TB PCIe NVMe Gen4 x4",
            OS: "Windows 11 Home",
          },
        },
        {
        id: 5,
        name: "Dell G16 (7630) Gaming Laptop",
        price: 1499.99,
        category: "Laptops",
        brand: "Dell",
        image:
          "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g16-7630/media-gallery/white/notebook-g16-7630-nt-white-gallery-1.psd?fmt=png-alpha&pscan=auto&scl=1&hei=402&wid=536&qlt=100,1&resMode=sharp2&size=536,402&chrss=full",  // sample hero image
        additionalImages: [
          "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g16-7630/media-gallery/white/notebook-g16-7630-nt-white-gallery-3.psd?fmt=png-alpha&pscan=auto&scl=1&hei=402&wid=501&qlt=100,1&resMode=sharp2&size=501,402&chrss=full",
          "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g16-7630/media-gallery/white/notebook-g16-7630-nt-white-gallery-4.psd?fmt=png-alpha&pscan=auto&scl=1&hei=402&wid=586&qlt=100,1&resMode=sharp2&size=586,402&chrss=full",
          "https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g16-7630/media-gallery/white/notebook-g16-7630-nt-white-gallery-5.psd?fmt=png-alpha&pscan=auto&scl=1&hei=402&wid=586&qlt=100,1&resMode=sharp2&size=586,402&chrss=full"
        ],
        rating: 4.6,
        stock: 9,
        discount: 6,
        description:
          "Dell G16 (7630) is a solid mid-tier gaming and creative work laptop featuring a 16″ WQXGA 240Hz display, RTX 4060, and Intel i7-1365HX performance at great value.",
        specs: {
          Processor: "Intel Core i7-1365HX (14 cores, up to 5.0GHz)",
          Graphics: "NVIDIA GeForce RTX 4060 Laptop GPU, 8GB GDDR6",
          RAM: "16GB DDR5 4800MHz (Upgradeable)",
          Storage: "1TB PCIe Gen4 SSD",
          Display: "16″ WQXGA (2560×1600), 240Hz, Anti-Glare",
          Weight: "~6 lb (2.7 kg)",
          OS: "Windows 11 Home"
         },
        },
        {
          id: 6,
          name: "Asus ROG Zephyrus G14 (2025)",
          price: 1799.99,
          category: "Laptops",
          brand: "Asus",
          image:
            "https://dlcdnwebimgs.asus.com/gain/4EF58E53-1C62-44B8-8163-A6A2F4C5BC11/w1000/h732",
          additionalImages: [
            "https://dlcdnwebimgs.asus.com/gain/7EECADE2-49E3-4C73-8708-17171EE5C201/w1000/h732",
            "https://dlcdnwebimgs.asus.com/gain/5C0FBE7F-3067-45BB-8D89-87FBA3D782A8/w1000/h732",
            "https://dlcdnwebimgs.asus.com/gain/9664B41F-09C8-4737-B3BA-569F49152316/w1000/h732"
          ],
          rating: 4.7,
          stock: 12,
          discount: 10,
          description:
            "Asus ROG Zephyrus G14 (2025) with Ryzen AI 9 HX 370, NVIDIA GeForce RTX 5080, OLED 14″ 2880x1800 120Hz display, up to 64GB RAM, and up to 2TB SSD.",
          specs: {
            Processor: "AMD Ryzen AI 9 HX 370 (10 cores, max boost clock TBD)",
            Graphics: "NVIDIA GeForce RTX 5080 Laptop GPU (up to)",
            RAM: "Up to 64GB DDR5 (2 Slots)",
            Storage: "Up to 2TB PCIe NVMe SSD",
            Display: "14″ OLED, 2880×1800, 120Hz",
            Weight: "~3.5 lb (1.59 kg)",
            OS: "Windows 11 Home"
          }
        },
        {
          id: 7,
          name: "MSI Cyborg 15 (2025) Gaming Laptop",
          price: 999.00,
          category: "Laptops",
          brand: "MSI",
          image:
            "https://asset.msi.com/resize/image/global/product/product_1710832427221ddfe311d964a72524b062853b9cf6.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png",
          additionalImages: [
            "https://asset.msi.com/resize/image/global/product/product_17108324276d0872836dfddeca71a41a6352ffb9df.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png",
            "https://asset.msi.com/resize/image/global/product/product_16662306748071a16fe9336a450e6677396d0f9855.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png",
            "https://asset.msi.com/resize/image/global/product/product_166623067192bcedebe0e593705d46f080a4ba0a09.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png"
          ],
          rating: 4.5,
          stock: 22,
          discount: 9,
          description:
            "The MSI Cyborg 15 (2025) offers affordable performance for gaming, CAD, and STEM work, featuring RTX 4050 graphics, a 144Hz screen, and 13th Gen Intel i7.",
          specs: {
            Processor: "Intel Core i7‑13620H (10 cores, up to 4.9GHz)",
            Graphics: "NVIDIA GeForce RTX 4050 Laptop GPU, 6GB GDDR6",
            RAM: "16GB DDR5 4800MHz (2 Slots)",
            Storage: "512GB PCIe NVMe SSD",
            Display: "15.6″ FHD (1920×1080), 144Hz IPS-Level",
            Weight: "~4.37 lb (1.98 kg)",
            OS: "Windows 11 Home"
          }
        },
        {
          id: 8,
          name: "Apple MacBook Air 13″ (M4, 2025)",
          price: 799.99,
          category: "Laptops",
          brand: "Apple",
          image:
            "https://m.media-amazon.com/images/I/712dp0yAydL._AC_SL1500_.jpg",
          additionalImages: [
            "https://m.media-amazon.com/images/I/81VE3E8cglL._AC_SL1500_.jpg",
            "https://m.media-amazon.com/images/I/61UGymuPNHL._AC_SL1500_.jpg",
            "https://m.media-amazon.com/images/I/61dHNAMoiFL._AC_SL1500_.jpg"
          ],
          rating: 4.8,
          stock: 18,
          discount: 20,
          description:
            "The 2025 MacBook Air 13″ with the M4 chip delivers incredible battery life, smooth macOS performance, and efficient multitasking in a slim, fanless chassis.",
          specs: {
            Processor: "Apple M4 chip (10-core CPU, 10-core GPU)",
            Graphics: "Integrated Apple M4 GPU",
            RAM: "16GB Unified Memory (default, configurable up to 24GB)",
            Storage: "256GB SSD (upgradeable up to 2TB)",
            Display: "13.6″ Liquid Retina (2560×1664), True Tone, 500 nits",
            Weight: "~2.7 lb (1.24 kg)",
            OS: "macOS Sonoma"
          }
        }

      ];

      // Function to show product modal
      function showProductModal(productId) {
        const product = products.find((p) => p.id === productId);
        if (!product) return;

        const modal = new bootstrap.Modal(
          document.getElementById("productModal")
        );
        const modalTitle = document.getElementById("productModalTitle");
        const modalImage = document.getElementById("modalProductImage");
        const modalName = document.getElementById("modalProductName");
        const modalRating = document.getElementById("modalProductRating");
        const modalBrandCategory = document.getElementById(
          "modalProductBrandCategory"
        );
        const modalPrice = document.getElementById("modalProductPrice");
        const modalOriginalPrice = document.getElementById(
          "modalProductOriginalPrice"
        );
        const modalStock = document.getElementById("modalProductStock");
        const modalDescription = document.getElementById(
          "modalProductDescription"
        );
        const modalSpecs = document.getElementById("productSpecs");
        const modalAddToCart = document.getElementById("modalAddToCart");

        // Set modal content
        modalTitle.textContent = product.name;
        modalImage.src = product.image;
        modalName.textContent = product.name;
        modalRating.innerHTML =
          renderRating(product.rating) +
          ` <span class="text-muted">(${product.rating.toFixed(1)})</span>`;
        modalBrandCategory.textContent = `${product.brand} | ${product.category}`;
        modalPrice.textContent = `$${product.price.toFixed(2)}`;

        if (product.originalPrice) {
          modalOriginalPrice.innerHTML = `<del class="text-muted">$${product.originalPrice.toFixed(
            2
          )}</del>`;
        } else {
          modalOriginalPrice.innerHTML = "";
        }

        modalStock.textContent =
          product.stock > 0
            ? `In Stock (${product.stock} available)`
            : "Out of Stock";
        modalStock.className = `badge ${
          product.stock > 0 ? "bg-success" : "bg-danger"
        }`;
        modalDescription.textContent = product.description;

        // Set product specs
        modalSpecs.innerHTML = "";
        for (const [key, value] of Object.entries(product.specs)) {
          modalSpecs.innerHTML += `
                    <tr>
                        <th scope="row" class="text-muted">${key}</th>
                        <td>${value}</td>
                    </tr>
                `;
        }

        // Set thumbnail images
        document
          .querySelectorAll(".product-thumbnail")
          .forEach((thumb, index) => {
            if (product.additionalImages && product.additionalImages[index]) {
              thumb.src = product.additionalImages[index];
              thumb.style.display = "block";
              thumb.addEventListener("click", () => {
                modalImage.src = product.additionalImages[index];
              });
            } else {
              thumb.style.display = "none";
            }
          });

        // Set add to cart button
        modalAddToCart.setAttribute("data-id", product.id);
        modalAddToCart.disabled = product.stock <= 0;

        // Show modal
        modal.show();
      }

      // Function to render star rating
      function renderRating(rating) {
        let stars = "";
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
      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      function addToCart(productId, quantity = 1) {
        const product = products.find((p) => p.id === productId);
        if (!product) return;

        const existingItem = cart.find((item) => item.id === productId);

        if (existingItem) {
          if (existingItem.quantity + quantity <= product.stock) {
            existingItem.quantity += quantity;
          } else {
            alert("Cannot add more than available stock");
            return;
          }
        } else {
          cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: quantity,
          });
        }

        localStorage.setItem("cart", JSON.stringify(cart));
        updateCartCount();

        // Show success toast
        showToast(
          `${
            quantity > 1 ? `${quantity} x ${product.name}` : product.name
          } added to cart!`
        );
      }

      function showToast(message) {
        const toastContainer = document.createElement("div");
        toastContainer.className = "toast show";
        toastContainer.setAttribute("role", "alert");
        toastContainer.setAttribute("aria-live", "assertive");
        toastContainer.setAttribute("aria-atomic", "true");
        toastContainer.innerHTML = `
                <div class="toast-header bg-success text-white">
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            `;

        document.body.appendChild(toastContainer);

        // Auto-hide after 3 seconds
        setTimeout(() => {
          toastContainer.classList.remove("show");
          setTimeout(() => toastContainer.remove(), 300);
        }, 3000);
      }

      function updateCartCount() {
        const count = cart.reduce((total, item) => total + item.quantity, 0);
        document.querySelectorAll(".cart-count").forEach((el) => {
          el.textContent = count;
        });
      }

      // Initialize page
      document.addEventListener("DOMContentLoaded", function () {
        // Initialize carousel
        const carousel = new bootstrap.Carousel("#heroCarousel", {
          interval: 5000,
          ride: "carousel",
        });

        // Add event listeners to View Details buttons
        document.querySelectorAll(".view-details").forEach((button) => {
          button.addEventListener("click", function () {
            const productId = parseInt(this.getAttribute("data-id"));
            showProductModal(productId);
          });
        });

        // Add event listeners to Add to Cart buttons
        document.querySelectorAll(".add-to-cart").forEach((button) => {
          button.addEventListener("click", function () {
            const productId = parseInt(this.getAttribute("data-id"));
            addToCart(productId, 1);
          });
        });

        // Quantity controls in modal
        document
          .getElementById("quantityIncrement")
          .addEventListener("click", function () {
            const quantityInput = document.getElementById("productQuantity");
            quantityInput.value = parseInt(quantityInput.value) + 1;
          });

        document
          .getElementById("quantityDecrement")
          .addEventListener("click", function () {
            const quantityInput = document.getElementById("productQuantity");
            if (parseInt(quantityInput.value) > 1) {
              quantityInput.value = parseInt(quantityInput.value) - 1;
            }
          });

        // Modal add to cart button
        document
          .getElementById("modalAddToCart")
          .addEventListener("click", function () {
            const productId = parseInt(this.getAttribute("data-id"));
            const quantity = parseInt(
              document.getElementById("productQuantity").value
            );
            addToCart(productId, quantity);

            // Close modal after adding to cart
            bootstrap.Modal.getInstance(
              document.getElementById("productModal")
            ).hide();
          });

        // Initialize cart count
        updateCartCount();
      });
    </script>
  </body>
</html>
