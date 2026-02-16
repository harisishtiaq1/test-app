<header class="shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
        <div class="container">
            
            <!-- Logo -->
            <a class="navbar-brand fw-bold fs-4 text-primary" href="#">
                MyWebsite
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="#">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#">About</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                            Services
                        </a>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="#">Web Design</a></li>
                            <li><a class="dropdown-item" href="#">Development</a></li>
                            <li><a class="dropdown-item" href="#">SEO</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#">Contact</a>
                    </li>

                    <!-- CTA Button -->
                     @auth
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-primary px-4 rounded-pill">
                            {{ auth()->user()->name }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route("logout") }}">Log Out</a>
                    </li>
                    @else
<li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="{{ route("login.user") }}" class="btn btn-primary px-4 rounded-pill">
                            Login
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</header>
