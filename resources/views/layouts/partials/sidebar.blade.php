{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<div class="offcanvas-lg offcanvas-start bg-dark text-white d-flex flex-column" data-bs-theme="dark" tabindex="-1"
    id="sidebar">

    {{-- Sidebar Header --}}
    <div class="offcanvas-header">
        <a href="/" class="text-white text-decoration-none d-flex align-items-center">
            <i class="bi bi-book-half fs-4 me-2"></i>
            <span class="fs-4 fw-bold sidebar-brand-text">LibraryMS</span>
        </a>
        <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    {{-- Sidebar Body (Navigation) --}}
    <div class="offcanvas-body d-flex flex-column p-0">
        <ul class="nav nav-pills flex-column mb-auto p-3">
            @if (auth()->user()->role_id == 1) {{-- Admin Links --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <span class="sidebar-link-text">Dashboard</span>
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <small class="nav-link text-secondary text-uppercase fw-bold ps-0">
                        <span class="sidebar-link-text">User Management</span>
                    </small>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.librarians.index') }}"
                        class="nav-link {{ request()->routeIs('admin.librarians.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace me-2"></i>
                        <span class="sidebar-link-text">Librarians</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.members.index') }}"
                        class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        <span class="sidebar-link-text">Members</span>
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <small class="nav-link text-secondary text-uppercase fw-bold ps-0">
                        <span class="sidebar-link-text">Management</span>
                    </small>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.genre_author.index') }}"
                        class="nav-link {{ request()->routeIs('admin.genre_author.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill me-2"></i>
                        <span class="sidebar-link-text">Genre & Author</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.books.index') }}"
                        class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-richtext me-2"></i>
                        <span class="sidebar-link-text">Books</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.overdue.index') }}"
                        class="nav-link {{ request()->routeIs('admin.overdue.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-x-fill me-2"></i>
                        <span class="sidebar-link-text">Overdue Books</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.imports.create') }}"
                        class="nav-link {{ request()->routeIs('admin.imports.*') ? 'active' : '' }}">
                        <i class="bi bi-cloud-upload-fill me-2"></i>
                        <span class="sidebar-link-text">Bulk Imports</span>
                    </a>
                </li>
            @elseif(auth()->user()->role_id == 2)
                {{-- Librarian Links --}}
                <li class="nav-item">
                    <a href="{{ route('librarian.dashboard') }}"
                        class="nav-link {{ request()->routeIs('librarian.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <span class="sidebar-link-text">Dashboard</span>
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <small class="nav-link text-secondary text-uppercase fw-bold ps-0">
                        <span class="sidebar-link-text">Circulation</span>
                    </small>
                </li>

                <li class="nav-item">
                    <a href="{{ route('librarian.requests.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.requests.*') ? 'active' : '' }}">
                        <i class="bi bi-bell-fill me-2"></i>
                        <span class="sidebar-link-text">Manage Requests</span>
                        @php
                            // Fetch count of pending requests to show a badge
                            $pendingCount = \App\Models\Borrowing::where('status', 'pending')->count();
                        @endphp
                        @if ($pendingCount > 0)
                            <span class="badge bg-danger ms-auto">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>



                <li class="nav-item">
                    <a href="{{ route('librarian.borrowings.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.borrowings.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-down-up me-2"></i>
                        <span class="sidebar-link-text">Issue & Return</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('librarian.reservations.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.reservations.*') ? 'active' : '' }}">
                        <i class="bi bi-bookmark-star-fill me-2"></i>
                        <span class="sidebar-link-text">Manage Reservations</span>
                        @php
                            $reservedCount = \App\Models\Borrowing::where('status', 'reserved')->count();
                        @endphp
                        @if ($reservedCount > 0)
                            <span class="badge bg-warning text-dark ms-auto">{{ $reservedCount }}</span>
                        @endif
                    </a>
                </li>

                {{-- NEW: Overdue Books Link --}}
                <li class="nav-item">
                    <a href="{{ route('librarian.overdue.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.overdue.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-x-fill me-2"></i>
                        <span class="sidebar-link-text">Overdue Books</span>
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <small class="nav-link text-secondary text-uppercase fw-bold ps-0">
                        <span class="sidebar-link-text">Management</span>
                    </small>
                </li>
                <li class="nav-item">
                    <a href="{{ route('librarian.genre_author.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.genre_author.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill me-2"></i>
                        <span class="sidebar-link-text">Genre & Author</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('librarian.books.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.books.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-richtext me-2"></i>
                        <span class="sidebar-link-text">Books</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('librarian.members.index') }}"
                        class="nav-link {{ request()->routeIs('librarian.members.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        <span class="sidebar-link-text">Members</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('librarian.imports.create') }}"
                        class="nav-link {{ request()->routeIs('librarian.imports.*') ? 'active' : '' }}">
                        <i class="bi bi-cloud-upload-fill me-2"></i>
                        <span class="sidebar-link-text">Bulk Imports</span>
                    </a>
                </li>
            @elseif(auth()->user()->role_id == 3)
                {{-- Member Links --}}
                <li class="nav-item">
                    <a href="{{ route('member.dashboard') }}"
                        class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <span class="sidebar-link-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('member.books.index') }}"
                        class="nav-link {{ request()->routeIs('member.books.*') ? 'active' : '' }}">
                        <i class="bi bi-journals me-2"></i>
                        <span class="sidebar-link-text">Browse Books</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('member.history.index') }}"
                        class="nav-link {{ request()->routeIs('member.history.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history me-2"></i>
                        <span class="sidebar-link-text">My History</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('member.reservations.index') }}"
                        class="nav-link {{ request()->routeIs('member.reservations.*') ? 'active' : '' }}">
                        <i class="bi bi-bookmark-star-fill me-2"></i>
                        <span class="sidebar-link-text">My Reservations</span>
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <a href="{{ route('member.profile.show') }}"
                        class="nav-link {{ request()->routeIs('member.profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person-circle me-2"></i>
                        <span class="sidebar-link-text">My Profile</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</div>
