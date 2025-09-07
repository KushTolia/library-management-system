<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm">
    <div class="container-fluid">

        {{-- NEW: Desktop Sidebar Collapse Button (only shows on large screens) --}}
        <button class="btn btn-outline-secondary me-2 d-none d-lg-block" type="button" id="sidebarCollapseBtn">
            <i class="bi bi-list"></i>
        </button>

        {{-- Mobile Sidebar Toggle Button (this one triggers the offcanvas and only shows on small screens) --}}
        <button class="btn btn-outline-secondary me-2 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">
                {{-- Welcome Text --}}
                <li class="nav-item me-3 d-none d-md-block">
                    <span class="navbar-text text-muted">
                        👋 Welcome, {{ Auth::user()->name ?? 'Guest' }}
                    </span>
                </li>

                {{-- Sign Out Button --}}
                <li class="nav-item">
                    <form action="{{ route('sign-out') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>