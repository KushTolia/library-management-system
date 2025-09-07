<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <i class="bi bi-book-half fs-4 me-2"></i>
            <span class="fs-4 fw-bold">LibraryMS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('public.books.index') }}">Browse Books</a>
                </li>
                
                {{-- FIX: Grouped the action buttons together for better UI/UX --}}
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <div class="d-flex gap-2">
                        {{-- Secondary action: Sign In --}}
                        <a class="btn btn-outline-primary" href="{{ route('sign-in') }}">Sign In</a>
                        {{-- Primary action: Sign Up --}}
                        <a class="btn btn-primary" href="{{ route('sign-up') }}">Sign Up</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>