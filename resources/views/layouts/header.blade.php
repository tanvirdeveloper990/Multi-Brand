@php
use App\Models\Wishlist;
$wishlistCount = 0;
if (auth()->check()) {
    $wishlistCount = Wishlist::where('user_id', auth()->id())->count();
}
@endphp


@php
    $marqueeItems = array_filter([
        $setting->scrolling_text_1 ?? null,
        $setting->scrolling_text_2 ?? null,
        $setting->scrolling_text_3 ?? null,
    ]);
    if (empty($marqueeItems)) {
        $marqueeItems = [
            'New Arrivals Just Dropped',
            '100% Authentic Products',
            'Free Shipping Over 1500Tk',
        ];
    }
    $textColor      = $setting->marquee_text_color      ?? '#ffffff';
    $separatorColor = $setting->marquee_separator_color ?? '#F97316';
    $marqueeBg      = $setting->marquee_bg_color        ?? '#000000';
    $speed          = $setting->marquee_speed           ?? '30s';
@endphp








    <!-- ===================== TOP BAR ===================== -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <p class="mb-0 top-msg">{{$setting->topbar_text}}</p>
            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-md-inline follow-text">Follow us:</span>
                <a href="{{$setting->facebook}}"><i class="bi bi-facebook"></i></a>
                <a href="{{$setting->instagram}}"><i class="bi bi-instagram"></i></a>
                <a href="{{$setting->twitter}}"><i class="bi bi-twitter-x"></i></a>
                <a href="{{$setting->youtube}}"><i class="bi bi-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- ===================== HEADER (STICKY) ===================== -->
<header class="site-header" id="siteHeader">
    <div class="header-top">
        <div class="container">
            <div class="header-inner d-flex align-items-center justify-content-between">

                <button class="hamburger-btn d-lg-none" id="hamburgerBtn" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>

                <a href="/" class="logo d-flex align-items-center">
                    <img src="{{Storage::url($setting->header_logo)}}" alt="{{ $setting->company_name }}" class="logo-img">
                </a>

             
                <!-- Outer wrapper takes the place & sizing that .search-form had -->
                <div class="d-none d-md-flex position-relative" id="desktopSearchForm" style="flex: 1; max-width: 600px;">

                    <!-- Inner form keeps ALL original pill styling from main.css -->
                    <form class="search-form d-flex" style="width: 100%;">
                        <input type="text" id="searchInput" placeholder="Search for shoes, brands..." autocomplete="off">
                        <button type="submit"><i class="bi bi-search"></i></button>
                    </form>

                    <!-- Dropdown sits outside the clipped/pill form -->
                    <div id="searchResults" class="search-results-dropdown d-none"></div>
                </div>

                <div class="header-actions d-flex align-items-center">

                    <!-- Mobile Search Toggle (mobile only) -->
                    <button class="action-link search-toggle-btn d-md-none" id="mobileSearchToggle"
                        aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>

                    <div class="account-hover">
                        <a href="#" class="action-link">
                            <i class="bi bi-person"></i>
                            <span class="d-none d-lg-inline">Login</span>
                        </a>
                    </div>

                    <a href="javascript:void(0)" class="action-link cart-toggle" id="cartToggle">
                        <i class="bi bi-bag"></i>
                        <span class="cart-count">3</span>
                        <span class="d-none d-lg-inline ms-1">Cart</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">

        <!-- ===================== MOBILE SEARCH BAR ===================== -->
        <div class="mobile-search-bar d-md-none" id="mobileSearchBar">
            <div class="mobile-search-inner" style="position: relative;">
                <i class="bi bi-search mobile-search-icon"></i>
                <input type="text" id="searchInputMobile" placeholder="Search for shoes, brands..." autocomplete="off">
                <button type="button" id="mobileSearchClose" aria-label="Close search">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div id="searchResultsMobile" class="search-results-dropdown"></div>
            </div>
        </div>

        <!-- ===================== DESKTOP NAVBAR ===================== -->
        <nav class="main-nav d-none d-lg-block">
            <ul class="nav-list">
                <li class="nav-item has-mega">
                    <a href="#" class="nav-link-custom active">Apex <i class="bi bi-chevron-down"></i></a>
                    <div class="mega-menu">
                        <a href="#"><i class="bi bi-emoji-smile"></i> Kids</a>
                        <a href="#"><i class="bi bi-person-dress"></i> Women</a>
                        <a href="#"><i class="bi bi-person"></i> Men</a>
                    </div>
                </li>
                <li class="nav-item"><a href="#" class="nav-link-custom">Bata</a></li>
                <li class="nav-item"><a href="#" class="nav-link-custom">Boy Own Brand</a></li>
                <li class="nav-item"><a href="#" class="nav-link-custom">Chinis Collection</a></li>
                <li class="nav-item"><a href="#" class="nav-link-custom">Accessories</a></li>
            </ul>
        </nav>
    </div>
</header>

    <!-- ===================== MOBILE LEFT SIDEBAR ===================== -->
    <div class="mobile-overlay" id="mobileOverlay"></div>
    <aside class="mobile-sidebar" id="mobileSidebar">
        <div class="mobile-sidebar-head">
            <span class="logo-text">MultiBrand<span class="logo-accent">FOOTWEAR</span></span>
            <button id="mobileSidebarClose"><i class="bi bi-x-lg"></i></button>
        </div>

        <ul class="mobile-nav-list">
            <li class="mobile-nav-item">
                <div class="mobile-nav-link" data-toggle="submenu">
                    Apex <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="mobile-submenu">
                    <li><a href="#"><i class="bi bi-emoji-smile"></i> Kids</a></li>
                    <li><a href="#"><i class="bi bi-person-dress"></i> Women</a></li>
                    <li><a href="#"><i class="bi bi-person"></i> Men</a></li>
                </ul>
            </li>
            <li class="mobile-nav-item"><a href="#" class="mobile-nav-link">Bata</a></li>
            <li class="mobile-nav-item"><a href="#" class="mobile-nav-link">Boy Own Brand</a></li>
            <li class="mobile-nav-item"><a href="#" class="mobile-nav-link">Chinis Collection</a></li>
            <li class="mobile-nav-item"><a href="#" class="mobile-nav-link">Accessories</a></li>
        </ul>

        <div class="mobile-sidebar-footer">
            <a href="#" class="acc-btn acc-btn-primary"><i class="bi bi-person me-1"></i> Login</a>
            <a href="#" class="acc-btn acc-btn-outline">Create Account</a>
        </div>
    </aside>

    <!-- ===================== CART OFFCANVAS (desktop: right slide | mobile: bottom sheet) ===================== -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <aside class="cart-sidebar" id="cartSidebar">
        <div class="cart-sidebar-drag-handle d-lg-none"></div>
        <div class="cart-sidebar-head">
            <h5 class="mb-0"><i class="bi bi-bag me-2"></i>Your Cart <span class="cart-item-count">(3)</span></h5>
            <button class="cart-close" id="cartClose"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="cart-sidebar-body">
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=200&q=80" alt="shoe">
                <div class="cart-item-info">
                    <p class="cart-item-title">Apex Men's Running Shoe</p>
                    <span class="cart-item-variant">Size: 42 | Black</span>
                    <div class="cart-item-bottom">
                        <div class="qty-box"><button class="qty-minus">-</button><span>1</span><button
                                class="qty-plus">+</button></div>
                        <span class="cart-item-price">৳2,450</span>
                    </div>
                </div>
                <button class="cart-item-remove"><i class="bi bi-trash"></i></button>
            </div>

            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&q=80" alt="shoe">
                <div class="cart-item-info">
                    <p class="cart-item-title">Apex Men's Casual Shoe</p>
                    <span class="cart-item-variant">Size: 41 | Grey</span>
                    <div class="cart-item-bottom">
                        <div class="qty-box"><button class="qty-minus">-</button><span>1</span><button
                                class="qty-plus">+</button></div>
                        <span class="cart-item-price">৳2,150</span>
                    </div>
                </div>
                <button class="cart-item-remove"><i class="bi bi-trash"></i></button>
            </div>

            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=200&q=80" alt="shoe">
                <div class="cart-item-info">
                    <p class="cart-item-title">Apex Men's Sports Shoe</p>
                    <span class="cart-item-variant">Size: 43 | Navy</span>
                    <div class="cart-item-bottom">
                        <div class="qty-box"><button class="qty-minus">-</button><span>1</span><button
                                class="qty-plus">+</button></div>
                        <span class="cart-item-price">৳2,650</span>
                    </div>
                </div>
                <button class="cart-item-remove"><i class="bi bi-trash"></i></button>
            </div>
        </div>

        <div class="cart-sidebar-footer">
            <div class="cart-subtotal"><span>Subtotal</span><strong>৳7,250</strong></div>
            <a href="#" class="btn-checkout">Proceed to Checkout <i class="bi bi-arrow-right"></i></a>
            <a href="#" class="btn-viewcart">View Cart</a>
        </div>
    </aside>







<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('topbarTrack');
        if (!track) return;
        const original = Array.from(track.children);
        // 4x clone করো যাতে যতই কম item থাকুক loop সুন্দর হয়
        for (let i = 0; i < 4; i++) {
            original.forEach(function(item) {
                const clone = item.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
            });
        }
    });
</script>

<script>
    function togglePwd(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            if (icon) icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function toggleLoginDropdown(type) {
        const id = type === 'desktop' ? 'desktopLoginDropdown' : 'mobileLoginDropdown';
        const dropdown = document.getElementById(id);
        const backdrop = document.getElementById('loginBackdrop');
        if (!dropdown) return;
        const isHidden = dropdown.classList.contains('hidden');
        closeLoginDropdowns();
        if (isHidden) {
            dropdown.classList.remove('hidden');
            if (backdrop) backdrop.classList.remove('hidden');
        }
    }

    function closeLoginDropdowns() {
        ['desktopLoginDropdown', 'mobileLoginDropdown'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        });
        const backdrop = document.getElementById('loginBackdrop');
        if (backdrop) backdrop.classList.add('hidden');
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (!sidebar) return;
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        if (isOpen) {
            sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        } else {
            const cart = document.getElementById('cartSidebar');
            if (cart && !cart.classList.contains('translate-x-full')) {
                cart.classList.add('translate-x-full');
            }
            sidebar.classList.remove('-translate-x-full');
            if (overlay) overlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeAllPanels() {
        const sidebar = document.getElementById('sidebar');
        const cart = document.getElementById('cartSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (sidebar) sidebar.classList.add('-translate-x-full');
        if (cart) cart.classList.add('translate-x-full');
        if (overlay) overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function toggleMobileSearch() {
        const container = document.getElementById('mobileSearchContainer');
        const input = document.getElementById('searchInputMobile');
        if (!container) return;
        const isHidden = container.classList.contains('hidden');
        if (isHidden) {
            container.classList.remove('hidden');
            if (input) setTimeout(() => input.focus(), 100);
        } else {
            container.classList.add('hidden');
        }
    }

    function toggleCategory(id) {
        const content = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');
        if (!content) return;
        const isHidden = content.classList.contains('hidden');
        if (isHidden) {
            content.classList.remove('hidden');
            if (icon) icon.classList.add('rotate-180');
        } else {
            content.classList.add('hidden');
            if (icon) icon.classList.remove('rotate-180');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        closeAllPanels();
        closeLoginDropdowns();
    });
</script>