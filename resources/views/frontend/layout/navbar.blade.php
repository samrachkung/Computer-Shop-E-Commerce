<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
            <i class="fas fa-microchip me-2 text-primary"></i> Computer Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item">
                    <a class="nav-link active" href="{{url('/')}}">
                        <i class="fas fa-home me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('shop')}}">
                        <i class="fas fa-store me-1"></i> Shop
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('about')}}">
                        <i class="fas fa-info-circle me-1"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('contact')}}">
                        <i class="fas fa-envelope me-1"></i> Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('track-order')}}">
                        <i class="fas fa-shipping-fast me-1"></i> Track Order
                    </a>
                </li>
            </ul>
            <form class="d-flex me-3" role="search">
                <input class="form-control form-control-sm rounded-pill me-2" type="search" placeholder="Search products..." aria-label="Search">
                <button class="btn btn-primary btn-sm rounded-pill" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <a href="{{url('cart')}}" class="btn btn-outline-light position-relative">
                <i class="fas fa-shopping-cart"></i>
                <span class="d-none d-lg-inline ms-1">Cart</span>
                <span class="badge bg-danger cart-count position-absolute top-0 start-100 translate-middle rounded-pill px-2">0</span>
            </a>
            <a href="{{url('myProfile')}}" class="btn btn-outline-primary ms-2 d-none d-lg-inline rounded-circle" title="Profile">
                <i class="fas fa-user"></i>
            </a>
        </div>
    </div>
</nav>
