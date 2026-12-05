<nav id="sidebar" aria-label="Main Navigation">
    <div class="content-header">
        <a class="fw-semibold text-dual" href="{{ route('admin.dashboard') }}">
            <span class="smini-visible">
                <i class="fa fa-circle-notch text-primary"></i>
            </span>
            <span class="smini-hide fs-5 tracking-wider">{{ config('app.name') }}</span>
        </a>
        <div class="d-flex align-items-center gap-1">
            <div class="dropdown">
                <button type="button" class="btn btn-sm btn-alt-secondary" id="sidebar-dark-mode-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="far fa-fw fa-moon" data-dark-mode-icon=""></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end smini-hide border-0"
                    aria-labelledby="sidebar-dark-mode-dropdown">
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout"
                        data-action="dark_mode_off" data-dark-mode="off">
                        <i class="far fa-sun fa-fw opacity-50"></i>
                        <span class="fs-sm fw-medium">Light</span>
                    </button>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout"
                        data-action="dark_mode_on" data-dark-mode="on">
                        <i class="far fa-moon fa-fw opacity-50"></i>
                        <span class="fs-sm fw-medium">Dark</span>
                    </button>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout"
                        data-action="dark_mode_system" data-dark-mode="system">
                        <i class="fa fa-desktop fa-fw opacity-50"></i>
                        <span class="fs-sm fw-medium">System</span>
                    </button>
                </div>
            </div>
            <a class="d-lg-none btn btn-sm btn-alt-secondary ms-1" data-toggle="layout" data-action="sidebar_close"
                href="javascript:void(0)">
                <i class="fa fa-fw fa-times"></i>
            </a>
        </div>
    </div>
    <div class="js-sidebar-scroll">
        <div class="content-side">
            <ul class="nav-main">
                @can('dashboard.view')
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}">
                            <i class="nav-main-link-icon si si-speedometer"></i>
                            <span class="nav-main-link-name">Dashboard</span>
                        </a>
                    </li>
                @endcan

                @can('pos.access')
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}"
                            href="{{ route('admin.pos.index') }}">
                            <i class="nav-main-link-icon fa-solid fa-bag-shopping"></i>
                            <span class="nav-main-link-name">POS</span>
                        </a>
                    </li>
                @endcan
                @can('orders.view')
                    <li class="nav-main-heading">Order Management</li>
                    <li
                        class="nav-main-item {{ request()->routeIs(['admin.orders.*', 'admin.deliver.details']) ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" href="#">
                            <i class="nav-main-link-icon fas fa-cart-arrow-down"></i>
                            <span class="nav-main-link-name">Orders</span>
                        </a>

                        <ul class="nav-main-submenu">
                            @php
                                $ordersMenu = [
                                    ['route' => 'all', 'label' => 'All', 'badge' => 'info'],
                                    ['route' => 'pending', 'label' => 'Pending', 'badge' => 'info'],
                                    ['route' => 'on_review', 'label' => 'On Review', 'badge' => 'warning'],
                                    ['route' => 'schedule', 'label' => 'Scheduled Delivery', 'badge' => 'warning'],
                                    ['route' => 'confirmed', 'label' => 'Confirmed', 'badge' => 'info'],
                                    [
                                        'route' => 'out_for_delivery',
                                        'label' => 'Out for Delivery',
                                        'badge' => 'warning',
                                    ],
                                    ['route' => 'delivered', 'label' => 'Delivered', 'badge' => 'info'],
                                    ['route' => 'failed', 'label' => 'Failed to Delivered', 'badge' => 'danger'],
                                    ['route' => 'canceled', 'label' => 'Canceled', 'badge' => 'danger'],
                                    ['route' => 'returned', 'label' => 'Returned', 'badge' => 'danger'],
                                ];
                            @endphp

                            @foreach ($ordersMenu as $item)
                                @php
                                    $isActive =
                                        request()->routeIs('admin.orders.list') &&
                                        request()->route('type') == $item['route'];
                                @endphp
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ $isActive ? 'active' : '' }}"
                                        href="{{ route('admin.orders.list', $item['route']) }}">
                                        <span class="nav-main-link-name">
                                            <i
                                                class="fas fa-circle fa-2xs text-{{ $isActive ? 'success' : 'muted' }} me-2"></i>
                                            {{ $item['label'] }}
                                        </span>
                                        <span
                                            class="badge badge-soft-{{ $item['badge'] }} badge-pill ml-1">{{ ordersCount($item['route']) }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endcan
                @can('transactions.view')
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ request()->routeIs('admin.transactions') ? 'active' : '' }}"
                            href="{{ route('admin.transactions') }}">
                            <i class="nav-main-link-icon fa-solid fa-money-bill-wave"></i>
                            <span class="nav-main-link-name">Transactions</span>
                        </a>
                    </li>
                @endcan
                @canany(['categories.view', 'categories.manage', 'subcategories.view', 'subcategories.manage',
                    'subsubcategories.view', 'subsubcategories.manage', 'brands.view', 'brands.manage', 'attributes.view',
                    'attributes.manage', 'products.view', 'products.create', 'products.update', 'products.delete',
                    'reviews.view', 'reviews.manage'])
                    <li class="nav-main-heading">Product Management</li>
                    @canany(['categories.view', 'categories.manage', 'subcategories.view', 'subcategories.manage',
                        'subsubcategories.view', 'subsubcategories.manage'])
                        <li
                            class="nav-main-item {{ request()->routeIs('admin.category.*') ? 'open' : (request()->routeIs('admin.subcategory.*') ? 'open' : (request()->routeIs('admin.subsubcategory.*') ? 'open' : '')) }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="false" href="#">
                                <i class="nav-main-link-icon fas fa-file-invoice-dollar"></i>
                                <span class="nav-main-link-name">Category Setup</span>
                            </a>
                            <ul class="nav-main-submenu">
                                @canany(['categories.view', 'categories.manage'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.category.*') ? 'active' : '' }}"
                                            href="{{ route('admin.category.index') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-layer-group me-2"></i>Categories
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                                @canany(['subcategories.view', 'subcategories.manage'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.subcategory.*') ? 'active' : '' }}"
                                            href="{{ route('admin.subcategory.index') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-folder-open me-2"></i> Subcategories
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                                @canany(['subsubcategories.view', 'subsubcategories.manage'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.subsubcategory.*') ? 'active' : '' }}"
                                            href="{{ route('admin.subsubcategory.index') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-folder-open me-2"></i> Sub SubCategories
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                            </ul>
                        </li>
                    @endcanany
                    @canany(['brands.view', 'brands.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.brand.*') ? 'active' : '' }}"
                                href="{{ route('admin.brand.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fas fa-tags me-2"></i>Brands
                                </span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['attributes.view', 'attributes.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.attribute.*') ? 'active' : '' }}"
                                href="{{ route('admin.attribute.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fas fa-tags me-2"></i>Product Attribute Setup
                                </span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['products.view', 'products.create', 'products.update', 'products.delete'])
                        <li class="nav-main-item {{ request()->routeIs('admin.product.*') ? 'open' : '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="false" href="#">
                                <i class="nav-main-link-icon fas fa-file-invoice-dollar"></i>
                                <span class="nav-main-link-name">Products</span>
                            </a>
                            <ul class="nav-main-submenu">
                                @canany(['products.view', 'products.update', 'products.delete'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.product.index') ? 'active' : '' }}"
                                            href="{{ route('admin.product.index') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-layer-group me-2"></i>Product List
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                                @canany(['products.create'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.product.create') ? 'active' : '' }}"
                                            href="{{ route('admin.product.create') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-folder-open me-2"></i> Add New Product
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                                @canany(['products.view', 'products.delete'])
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ request()->routeIs('admin.product.trash') ? 'active' : '' }}"
                                            href="{{ route('admin.product.trash') }}">
                                            <span class="nav-main-link-name">
                                                <i class="fas fa-trash me-2"></i> Trash Product
                                            </span>
                                        </a>
                                    </li>
                                @endcanany
                            </ul>
                        </li>
                    @endcanany
                    @canany(['reviews.view', 'reviews.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.review.*') ? 'active' : '' }}"
                                href="{{ route('admin.review.index', ['status' => 0]) }}">
                                <span class="nav-main-link-name">
                                    <i class="fa fa-star me-2"></i>Product Reviews
                                </span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                {{-- Sunnah Shopping --}}
                @canany(['nav-menu.view', 'nav-menu.manage', 'banners.view', 'banners.manage',
                    'selected-categories.view', 'selected-categories.manage'])
                    <li class="nav-main-heading">
                        </i> Home Page Management
                    </li>
                    @canany(['nav-menu.view', 'nav-menu.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.navMenu.*') ? 'active' : '' }}"
                                href="{{ route('admin.navMenu.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fa-solid fa-bars-staggered me-2"></i>
                                    Navigation Menu
                                </span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['banners.view', 'banners.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}"
                                href="{{ route('admin.banner.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fa-solid fa-panorama me-2"></i>
                                    Banner Setup
                                </span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['selected-categories.view', 'selected-categories.manage'])
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.selectedCategory.*') ? 'active' : '' }}"
                                href="{{ route('admin.selectedCategory.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fa-solid fa-tags me-2"></i>
                                    Selected Category
                                </span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                @canany(['coupons.view', 'coupons.manage', 'offers.view', 'offers.manage', 'featured-products.view',
                    'featured-products.manage'])
                    <li class="nav-main-heading">
                        </i> Promotion management
                    </li>

                    <li
                        class="nav-main-item {{ request()->routeIs('admin.coupon.*') ? 'open' : (request()->routeIs('admin.todaysDeal.*') ? 'open' : (request()->routeIs('admin.offer.*') ? 'open' : (request()->routeIs('admin.featuredProduct.*') ? 'open' : ''))) }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fa-brands fa-square-web-awesome"></i>
                            <span class="nav-main-link-name">Offers & Deals</span>
                        </a>
                        <ul class="nav-main-submenu">
                            @canany(['coupons.view', 'coupons.manage'])
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ request()->routeIs('admin.coupon.index') ? 'active' : '' }}"
                                        href="{{ route('admin.coupon.index') }}">
                                        <span class="nav-main-link-name">
                                            <i class="fas fa-file-invoice me-2"></i> Coupon
                                        </span>
                                    </a>
                                </li>
                            @endcanany
                            @canany(['offers.view', 'offers.manage'])
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ request()->routeIs('admin.offer.*') ? 'active' : '' }}"
                                        href="{{ route('admin.offer.index') }}">
                                        <span class="nav-main-link-name">
                                            <i class="fas fa-file-invoice me-2"></i> Offers
                                        </span>
                                    </a>
                                </li>
                            @endcanany
                            {{-- <li class="nav-main-item">
                            <a class="nav-main-link {{ request()->routeIs('admin.todaysDeal.index') ? 'active' : '' }}"
                                href="{{ route('admin.todaysDeal.index') }}">
                                <span class="nav-main-link-name">
                                    <i class="fas fa-id-badge me-2"></i> Todays Deal
                                </span>
                            </a>
                        </li> --}}
                            @canany(['featured-products.view', 'featured-products.manage'])
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ request()->routeIs('admin.featuredProduct.index') ? 'active' : '' }}"
                                        href="{{ route('admin.featuredProduct.index') }}">
                                        <span class="nav-main-link-name">
                                            <i class="fas fa-id-badge me-2"></i> Featured Product
                                        </span>
                                    </a>
                                </li>
                            @endcanany
                        </ul>
                    </li>
                @endcanany

                @canany(['campaigns.view', 'campaigns.manage'])
                    <li class="nav-main-item {{ request()->routeIs('admin.campaign.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fa-solid fa-rocket"></i>
                            <span class="nav-main-link-name">Campaign Setup</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.campaign.product') ? 'active' : '' }}"
                                    href="{{ route('admin.campaign.product') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-cart-shopping me-2"></i> Product
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.campaign.index') ? 'active' : '' }}"
                                    href="{{ route('admin.campaign.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fa-solid fa-fire me-2"></i> Campaign
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany
                @canany(['sms.view', 'sms.manage'])
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ request()->routeIs('admin.sms.index') ? 'active' : '' }}"
                            href="{{ route('admin.sms.index') }}">
                            <span class="nav-main-link-name">
                                <i class="fa-solid fa-comment-sms me-2"></i>
                                SMS Campaign
                            </span>
                        </a>
                    </li>
                @endcanany


                @canany(['blogs.view', 'blogs.manage'])
                    <li class="nav-main-heading">
                        </i> Blog management
                    </li>
                    <li class="nav-main-item {{ request()->routeIs('admin.blog.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fa-brands fa-square-web-awesome"></i>
                            <span class="nav-main-link-name">Blog Management</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.blog.category') ? 'active' : '' }}"
                                    href="{{ route('admin.blog.category') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-layer-group me-2"></i> Blog Categories
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.blog.index') ? 'active' : '' }}"
                                    href="{{ route('admin.blog.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-blog me-2"></i> Blogs
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany


                @canany(['charity.view', 'charity.manage'])
                    {{-- Charity --}}
                    <li class="nav-main-heading">
                        </i> Charity Management
                    </li>

                    <li
                        class="nav-main-item {{ request()->routeIs('admin.charity.category.index') ? 'open' : (request()->routeIs('admin.charity.subcategory.index') ? 'open' : (request()->routeIs('admin.charity.content') ? 'open' : (request()->routeIs('admin.charity.content.create') ? 'open' : (request()->routeIs('admin.charity.content.edit') ? 'open' : '')))) }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fa-brands fa-square-web-awesome"></i>
                            <span class="nav-main-link-name">Charity Management</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.charity.category.index') ? 'active' : '' }}"
                                    href="{{ route('admin.charity.category.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-layer-group me-2"></i> Category
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.charity.subcategory.index') ? 'active' : '' }}"
                                    href="{{ route('admin.charity.subcategory.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-folder-open me-2"></i> Subcategory
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.charity.content') ? 'active' : (request()->routeIs('admin.charity.content.create') ? 'active' : (request()->routeIs('admin.charity.content.edit') ? 'active' : '')) }}"
                                    href="{{ route('admin.charity.content') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-folder-open me-2"></i> Content
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li
                        class="nav-main-item {{ request()->routeIs('admin.charity.donations') ? 'open' : (request()->routeIs('admin.charity.donors') ? 'open' : (request()->routeIs('admin.charity.donation.*') ? 'open' : (request()->routeIs('admin.charity.donors.*') ? 'open' : (request()->routeIs('admin.charity.donor.*') ? 'open' : '')))) }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fas fa-hand-holding-heart"></i>
                            <span class="nav-main-link-name">Charity</span>
                        </a>

                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.charity.donations') ? 'active' : (request()->routeIs('admin.charity.donation.*') ? 'active' : '') }}"
                                    href="{{ route('admin.charity.donations') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-hand-holding-usd me-2"></i> Donations
                                    </span>
                                </a>
                            </li>

                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.charity.donors') ? 'active' : (request()->routeIs('admin.charity.donor.*') ? 'active' : '') }}"
                                    href="{{ route('admin.charity.donors') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-users me-2"></i> Donors List
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany

                @canany(['customers.view', 'customers.manage'])
                    <li class="nav-main-heading">
                        </i> Users Management
                    </li>
                    <li class="nav-main-item {{ request()->routeIs('admin.customer.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">

                            <i class="nav-main-link-icon fas fa-id-badge"></i>
                            <span class="nav-main-link-name">Customer</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.customer.index') ? 'active' : '' }}"
                                    href="{{ route('admin.customer.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-file-invoice me-2"></i> Customer List
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany
                @canany(['users.view', 'users.manage'])
                    <li class="nav-main-item {{ request()->routeIs('admin.user.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">

                            <i class="nav-main-link-icon fas fa-user-astronaut"></i>
                            <span class="nav-main-link-name">Users</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.user.index') ? 'active' : '' }}"
                                    href="{{ route('admin.user.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-users me-2"></i> User List
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.user.create') ? 'active' : '' }}"
                                    href="{{ route('admin.user.create') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-circle-plus me-2"></i> Add New User
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany

                @canany(['pages.view', 'pages.manage'])
                    <li class="nav-main-heading">
                        </i> Pages Management
                    </li>
                    <li class="nav-main-item {{ request()->routeIs('admin.pages.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">

                            <i class="nav-main-link-icon fas fa-newspaper"></i>
                            <span class="nav-main-link-name">Pages</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.pages.footer.*') ? 'active' : '' }}"
                                    href="{{ route('admin.pages.footer.index') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-circle-plus me-2"></i>Footer Pages List
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany


                @canany(['settings.view', 'settings.manage'])
                    <li class="nav-main-heading">
                        </i> System Settings
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ request()->routeIs('admin.free-shipping') ? 'active' : '' }}"
                            href="{{ route('admin.free-shipping') }}">
                            <span class="nav-main-link-name">
                                <i class="fas fa-truck me-2"></i> Free Shipping
                            </span>
                        </a>
                    </li>
                    <li class="nav-main-item {{ request()->routeIs('admin.settings.*') ? 'open' : '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="false" href="#">

                            <i class="nav-main-link-icon fas fa-newspaper"></i>
                            <span class="nav-main-link-name">Settings</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.settings.business') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.business') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-building me-2"></i> Business Settings
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ request()->routeIs('admin.settings.app.*') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.app.core') }}">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-cog me-2"></i> App Settings
                                    </span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="#">
                                    <span class="nav-main-link-name">
                                        <i class="fas fa-circle-plus me-2"></i> Meta Settings
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany

                @canany(['roles.view', 'roles.manage', 'roles.assign'])
                    <li class="nav-main-item {{ request()->routeIs('admin.roles.*') ? 'open' : '' }}">
                        <a class="nav-main-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                            href="{{ route('admin.roles.index') }}">
                            <span class="nav-main-link-name">
                                <i class="fas fa-user-shield me-2"></i> Role Management System
                            </span>
                        </a>
                    </li>
                @endcanany
            </ul>
        </div>
    </div>
</nav>
