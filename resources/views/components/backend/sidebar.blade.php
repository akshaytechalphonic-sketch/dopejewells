<nav id="sidebar" class="bg-body d-flex flex-column h-100 shadow-sm">
    <!-- Sidebar Header / Logo -->
    <div class="sidebar-header d-flex align-items-center justify-content-center p-3 border-bottom text-center"
        style="height: var(--header-height);">
       
            <a class="navbar-brand d-inline-block" href="{{ route('home') }}" style="max-width: 180px;">
                <img src="{{ asset('/images/luxury/logo-dope.svg') }}" alt="dopejewells"
                    style="max-height: 40px; width: auto;">
            </a>
    </div>

    <!-- Sidebar Scrollable Menu -->
    <div class="sidebar-menu flex-grow-1 overflow-y-auto px-3 py-4 custom-scrollbar">
        <ul class="nav flex-column gap-1 mb-auto">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }} d-flex align-items-center gap-3 rounded px-3 py-2"
                    aria-current="page">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item mt-3 mb-1">
                <span class="text-uppercase text-muted fw-bold"
                    style="font-size: 0.7rem; letter-spacing: 0.5px;">E-Commerce</span>
            </li>

            @if (Auth::guard('admin')->check())
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.categories.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-diagram-2 fs-5 {{ request()->routeIs('admin.categories.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.brands.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.brands.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-tags fs-5 {{ request()->routeIs('admin.brands.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Brands
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.attributes.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.attributes.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-sliders fs-5 {{ request()->routeIs('admin.attributes.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Attributes
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.tags.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.tags.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-tag fs-5 {{ request()->routeIs('admin.tags.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Tags
                    </a>
                </li>
            @endif

                <li class="nav-item">
                <a href="#productsCollapse" data-bs-toggle="collapse"
                    class="nav-link d-flex align-items-center justify-content-between rounded px-3 py-2 {{ request()->routeIs('admin.products.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}"
                    aria-expanded="{{ request()->routeIs('admin.products.*') ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-box-seam fs-5 {{ request()->routeIs('admin.products.*') ? 'text-primary' : 'text-muted' }}"></i>
                        <span>Products</span>
                    </div>
                    <i class="bi bi-chevron-down fs-6 small transition-transform dropdown-indicator"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.products.*') ? 'show' : '' }}"
                    id="productsCollapse">
                    <ul class="nav flex-column ms-4 ps-2 border-start border-2 my-1 gap-1">
                        <li>
                            <a href="{{ route('admin.products.index') }}"
                                class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.products.index') ? 'fw-bold text-primary' : '' }}">All
                                Products</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products.create') }}"
                                class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.products.create') ? 'fw-bold text-primary' : '' }}">Add
                                New Product</a>
                        </li>
                    </ul>
                </div>
            </li>



            @if (Auth::guard('admin')->check())
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.vendors.pending') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.vendors.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-person-check fs-5 {{ request()->routeIs('admin.vendors.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Vendor Approvals
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.orders.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-cart fs-5 {{ request()->routeIs('admin.orders.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Orders
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('admin.financial.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.financial.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-bank fs-5 {{ request()->routeIs('admin.financial.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Accounting
                    </a>
                </li> --}}

                <li class="nav-item">
                    <a href="{{ route('admin.promotions.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.promotions.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-percent fs-5 {{ request()->routeIs('admin.promotions.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Promotions
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.inquiries.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.inquiries.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-chat-left-text fs-5 {{ request()->routeIs('admin.inquiries.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Customer Inquiries
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.reviews.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-star fs-5 {{ request()->routeIs('admin.reviews.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Product Reviews
                    </a>
                </li>
            @endif

            @if (Auth::guard('admin')->check())
                <!-- Multi-level Accordion Users -->
                {{-- <li class="nav-item">
                    <a href="#usersCollapse" data-bs-toggle="collapse"
                        class="nav-link d-flex align-items-center justify-content-between text-body rounded px-3 py-2 hover-bg"
                        aria-expanded="false">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-people fs-5 text-muted"></i>
                            <span>Users & Roles</span>
                        </div>
                        <i class="bi bi-chevron-down fs-6 small transition-transform dropdown-indicator"></i>
                    </a>
                    <div class="collapse" id="usersCollapse">
                        <ul class="nav flex-column ms-4 ps-2 border-start border-2 my-1 gap-1">
                            <li>
                                <a href="#" class="nav-link py-1 px-2 text-body rounded small hover-bg">Admins</a>
                            </li>
                            <li>
                                <a href="#" class="nav-link py-1 px-2 text-body rounded small hover-bg">Sellers</a>
                            </li>
                            <li>
                                <a href="#" class="nav-link py-1 px-2 text-body rounded small hover-bg">Buyers</a>
                            </li>
                        </ul>
                    </div>
                </li> --}}


                <li class="nav-item mt-3 mb-1">
                    <span class="text-uppercase text-muted fw-bold"
                        style="font-size: 0.7rem; letter-spacing: 0.5px;">Reports</span>
                </li>
                <li class="nav-item">
                    <a href="#reportsCollapse" data-bs-toggle="collapse"
                        class="nav-link d-flex align-items-center justify-content-between rounded px-3 py-2 {{ request()->routeIs('admin.reports.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}"
                        aria-expanded="{{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}">
                        <div class="d-flex align-items-center gap-3">
                            <i
                                class="bi bi-bar-chart-line fs-5 {{ request()->routeIs('admin.reports.*') ? 'text-primary' : 'text-muted' }}"></i>
                            <span>Reports</span>
                        </div>
                        <i class="bi bi-chevron-down fs-6 small transition-transform dropdown-indicator"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}"
                        id="reportsCollapse">
                        <ul class="nav flex-column ms-4 ps-2 border-start border-2 my-1 gap-1">
                            {{-- <li>
                                <a href="{{ route('admin.reports.vendors') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.reports.vendors') ? 'fw-bold text-primary' : '' }}">Vendor
                                    List</a>
                            </li> --}}
                            <li>
                                <a href="{{ route('admin.reports.customers') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.reports.customers') ? 'fw-bold text-primary' : '' }}">Customer
                                    List</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::guard('admin')->check())
                <li class="nav-item mt-3 mb-1">
                    <span class="text-uppercase text-muted fw-bold"
                        style="font-size: 0.7rem; letter-spacing: 0.5px;">Masters</span>
                </li>
                <li class="nav-item">
                    <a href="#mastersCollapse" data-bs-toggle="collapse"
                        class="nav-link d-flex align-items-center justify-content-between rounded px-3 py-2 {{ request()->routeIs('admin.uoms.*', 'admin.tax-groups.*', 'admin.hsn-sacs.*', 'admin.countries.*', 'admin.states.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}"
                        aria-expanded="{{ request()->routeIs('admin.uoms.*', 'admin.tax-groups.*', 'admin.hsn-sacs.*', 'admin.countries.*', 'admin.states.*') ? 'true' : 'false' }}">
                        <div class="d-flex align-items-center gap-3">
                            <i
                                class="bi bi-database fs-5 {{ request()->routeIs('admin.uoms.*', 'admin.tax-groups.*', 'admin.hsn-sacs.*', 'admin.countries.*', 'admin.states.*') ? 'text-primary' : 'text-muted' }}"></i>
                            <span>System Masters</span>
                        </div>
                        <i class="bi bi-chevron-down fs-6 small transition-transform dropdown-indicator"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.uoms.*', 'admin.tax-groups.*', 'admin.hsn-sacs.*', 'admin.countries.*', 'admin.states.*') ? 'show' : '' }}"
                        id="mastersCollapse">
                        <ul class="nav flex-column ms-4 ps-2 border-start border-2 my-1 gap-1">
                            <li>
                                <a href="{{ route('admin.hsn-sacs.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.hsn-sacs.*') ? 'fw-bold text-primary' : '' }}">HSN/SAC
                                    Codes</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.uoms.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.uoms.*') ? 'fw-bold text-primary' : '' }}">UOMs</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.tax-groups.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.tax-groups.*') ? 'fw-bold text-primary' : '' }}">Tax
                                    Groups</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.countries.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.countries.*') ? 'fw-bold text-primary' : '' }}">Countries</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.states.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.states.*') ? 'fw-bold text-primary' : '' }}">States</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.return-reasons.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.return-reasons.*') ? 'fw-bold text-primary' : '' }}">Return
                                    Reasons</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            <li class="nav-item mt-3 mb-1">
                <span class="text-uppercase text-muted fw-bold"
                    style="font-size: 0.7rem; letter-spacing: 0.5px;">Logistics</span>
            </li>

            @if (Auth::guard('admin')->check())
                <li class="nav-item">
                    <a href="{{ route('admin.shipments.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.shipments.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i class="bi bi-truck fs-5 {{ request()->routeIs('admin.shipments.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Shipments
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.returns.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.returns.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i class="bi bi-arrow-counterclockwise fs-5 {{ request()->routeIs('admin.returns.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Return Requests
                    </a>
                </li>
            @endif





            @if (Auth::guard('admin')->check())
                <li class="nav-item mt-3 mb-1">
                    <span class="text-uppercase text-muted fw-bold"
                        style="font-size: 0.7rem; letter-spacing: 0.5px;">CMS</span>
                </li>
                <li class="nav-item">
                    <a href="#blogCollapse" data-bs-toggle="collapse"
                        class="nav-link d-flex align-items-center justify-content-between rounded px-3 py-2 {{ request()->routeIs('admin.blog-*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}"
                        aria-expanded="{{ request()->routeIs('admin.blog-*') ? 'true' : 'false' }}">
                        <div class="d-flex align-items-center gap-3">
                            <i
                                class="bi bi-journal-text fs-5 {{ request()->routeIs('admin.blog-*') ? 'text-primary' : 'text-muted' }}"></i>
                            <span>Blog Management</span>
                        </div>
                        <i class="bi bi-chevron-down fs-6 small transition-transform dropdown-indicator"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.blog-*') ? 'show' : '' }}" id="blogCollapse">
                        <ul class="nav flex-column ms-4 ps-2 border-start border-2 my-1 gap-1">
                            <li>
                                <a href="{{ route('admin.blog-posts.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.blog-posts.index') ? 'fw-bold text-primary' : '' }}">All
                                    Posts</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.blog-posts.create') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.blog-posts.create') ? 'fw-bold text-primary' : '' }}">Add
                                    New Post</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.blog-categories.index') }}"
                                    class="nav-link py-1 px-2 text-body rounded small hover-bg {{ request()->routeIs('admin.blog-categories.*') ? 'fw-bold text-primary' : '' }}">Categories</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.faqs.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.faqs.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-question-circle fs-5 {{ request()->routeIs('admin.faqs.*') ? 'text-primary' : 'text-muted' }}"></i>
                        FAQs
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pages.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.pages.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-file-earmark-richtext fs-5 {{ request()->routeIs('admin.pages.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Pages
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.banners.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.banners.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-collection fs-5 {{ request()->routeIs('admin.banners.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Banners
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.media.index') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded px-3 py-2 {{ request()->routeIs('admin.media.*') ? 'active bg-primary bg-opacity-10 text-primary fw-medium' : 'text-body hover-bg' }}">
                        <i
                            class="bi bi-images fs-5 {{ request()->routeIs('admin.media.*') ? 'text-primary' : 'text-muted' }}"></i>
                        Media Library
                    </a>
                </li>
            @endif
            <li class="nav-item mt-3 mb-1">
                <span class="text-uppercase text-muted fw-bold"
                    style="font-size: 0.7rem; letter-spacing: 0.5px;">Sttings</span>
            </li>
            @if (Auth::guard('admin')->check())
                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}"
                        class="nav-link d-flex align-items-center gap-3 text-body rounded px-3 py-2 hover-bg">
                        <i class="bi bi-gear fs-5 text-muted"></i>
                        General Settings
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="#" class="nav-link d-flex align-items-center gap-3 text-body rounded px-3 py-2 hover-bg">
                        <i class="bi bi-shield-lock fs-5 text-muted"></i>
                        Security
                    </a>
                </li> --}}
            @endif


        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer p-3 border-top mt-auto bg-body-tertiary">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-success rounded-circle" style="width: 8px; height: 8px;"></div>
                <span class="small fw-medium text-muted">System Online</span>
            </div>
            <span class="badge bg-secondary">v1.0.0</span>
        </div>
    </div>
</nav>

<style>
    .hover-bg:hover {
        background-color: var(--bs-tertiary-bg);
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: var(--bs-border-color);
        border-radius: 4px;
    }

    [data-bs-toggle="collapse"][aria-expanded="true"] .dropdown-indicator {
        transform: rotate(180deg);
    }

    .transition-transform {
        transition: transform 0.2s ease-in-out;
    }
</style>
