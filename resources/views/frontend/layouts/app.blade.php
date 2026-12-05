<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title -->
    <title>@yield('title', 'App') | {{ config('app.name', 'Dev Hunter') }}</title>

    <!-- Required Meta Tags Always Come First -->
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Sunnah AtoZ">
    <meta name="keywords" content="Sunnah AtoZ">
    <meta name="author" content="Sunnah AtoZ">
    @php
        $favicon = setting()->favicon ?: 'favicon.ico';
    @endphp
    <link rel="icon" href="{{ asset_v($favicon) }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset_v($favicon) }}">
    <meta name="title-color" content="#ff9900">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Sunnah AtoZ">
    <meta name="msapplication-TileImage" content="{{ asset_v($favicon) }}">
    <meta name="msapplication-TileColor" content="#FFFFFF">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Manifest Link --}}
    <link rel="manifest" href="{{ url('/manifest.json') }}">
    <script defer src="{{ asset_v('frontend/assets/custom/install-prompt.js') }}"></script>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;display=swap"
        rel="stylesheet">

    <!-- CSS Implementing Plugins -->
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/css/font-electro.css') }}">

    <link rel="stylesheet" href="{{ asset_v('frontend/assets/vendor/animate.css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/vendor/hs-megamenu/src/hs.megamenu.css') }}">
    <link rel="stylesheet"
        href="{{ asset_v('frontend/assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/vendor/fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/vendor/slick-carousel/slick/slick.css') }}">
    <link rel="stylesheet"
        href="{{ asset_v('frontend/assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS Electro Template -->
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset_v('frontend/assets/custom/style.css') }}">

    @stack('header_script')

    <style>
        .vertical-menu.v1 #basicsCollapseOne .card-body,
        .vertical-menu.v1 .navbar-nav.u-header__navbar-nav {
            max-height: 420px;
            /* আপনার পছন্দমতো height */
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* সুন্দর দেখানোর জন্য কাস্টম scrollbar (optional) */
        .vertical-menu.v1 .navbar-nav.u-header__navbar-nav::-webkit-scrollbar {
            width: 5px;
        }

        .vertical-menu.v1 .navbar-nav.u-header__navbar-nav::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        /* মেগা-মেনু প্যানেলকে সুন্দর bounded card বানানো */
        .vertical-menu .hs-mega-menu,
        .vertical-menu .hs-sub-menu {
            background-color: #fff;
            border: 1px solid #eee;
            border-radius: 6px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            padding: 20px 24px;
            max-height: 420px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .vertical-menu .hs-mega-menu::-webkit-scrollbar,
        .vertical-menu .hs-sub-menu::-webkit-scrollbar {
            width: 5px;
        }

        .vertical-menu .hs-mega-menu::-webkit-scrollbar-thumb,
        .vertical-menu .hs-sub-menu::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .vertical-menu .vmm-tfw {
            position: relative;
        }

        .vertical-menu .vmm-bg {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 35%;
            z-index: 0;
        }

        .vertical-menu .u-header__mega-menu-wrapper {
            position: relative;
            z-index: 1;
        }

        #basicsCollapseOne .navbar-nav.u-header__navbar-nav {
            max-height: 420px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .vertical-menu {
            position: relative;
        }

        .vertical-menu .hs-mega-menu,
        .vertical-menu .hs-sub-menu {
            position: absolute;
            top: 0;
            left: 100%;
            /* ভার্টিকাল মেনুর ঠিক ডানপাশে বসবে */
            min-width: 500px;
        }
    </style>

</head>

<body>

    @include('frontend.layouts.partials.install_prompt')

    <!-- ========== HEADER ========== -->
    @include('frontend.layouts.partials.header')
    <!-- ========== END HEADER ========== -->

    <!-- ========== MAIN CONTENT ========== -->
    <main id="content" role="main">
        @yield('content')
    </main>
    <!-- ========== END MAIN CONTENT ========== -->

    <!-- ========== FOOTER ========== -->
    @include('frontend.layouts.partials.footer')
    <!-- ========== END FOOTER ========== -->

    <!-- ========== SECONDARY CONTENTS ========== -->
    <!-- Account Sidebar Navigation -->
    @include('frontend.layouts.partials.account_sidebar')
    <!-- End Account Sidebar Navigation -->
    <!-- ========== END SECONDARY CONTENTS ========== -->

    <!-- Mobile Footer Menu -->
    @include('frontend.layouts.partials.mobile_footer_menu')
    <!-- End Mobile Footer Menu -->

    <!-- Mobile Search Drawer -->
    @include('frontend.layouts.partials.search_drawer')
    <!-- End Mobile Search Drawer -->

    <!-- Scroll Progress Go to Top Button -->
    <a class="custom-scroll-top" href="#" id="scrollTopBtn">
        <svg class="progress-svg" width="50" height="50" viewBox="0 0 50 50">
            <!-- ভেতরের সলিড অরেঞ্জ গোল বৃত্ত -->
            <circle cx="25" cy="25" r="20" fill="#E5507F"></circle>
            <!-- চারপাশের প্রোগ্রেস রিং (যা স্ক্রোল করলে ফিল হবে) -->
            <circle class="progress-ring__bar" cx="25" cy="25" r="23" fill="none" stroke="#E5507F"
                stroke-width="3" stroke-dasharray="144.5" stroke-dashoffset="144.5"></circle>
        </svg>
        <!-- ওপরের দিকে যাওয়ার অ্যারো আইকন -->
        <span class="fa-solid fa-arrow-up u-go-to__inner mt-1"></span>
    </a>


    <!-- Floating Social Chat Widget -->
    @php
        $whatsappNumber = preg_replace('/\D+/', '', (string) setting()->whatsapp);
    @endphp
    <div class="floating-chat-widget">
        <!-- Sub Icons (Messenger & WhatsApp) -->
        <div class="chat-options">
            <a href="https://m.me/your-messenger-username" target="_blank" class="chat-option-btn messenger"
                title="Messenger">
                <i class="fa-brands fa-facebook-messenger fa-lg"></i>
            </a>
            @if ($whatsappNumber !== '')
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer"
                    class="chat-option-btn whatsapp" title="WhatsApp">
                    <i class="fa-brands fa-whatsapp fa-lg"></i>
                </a>
            @endif
        </div>

        <!-- Main Toggle Button -->
        <button class="chat-main-btn" id="chatToggleBtn" aria-label="Open chat">
            <!-- Message Icon (Default) -->
            <i class="fa-solid fa-comment-dots fa-xl" style="color: rgb(255, 255, 255);"></i>
            <!-- Close (X) Icon (Hidden by default) -->
            <svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                style="display: none;">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- JS Global Compulsory -->
    <script src="{{ asset_v('frontend/assets/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/jquery-migrate/dist/jquery-migrate.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/bootstrap/bootstrap.min.js') }}"></script>

    <!-- JS Implementing Plugins -->
    <script src="{{ asset_v('frontend/assets/vendor/appear.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/hs-megamenu/src/hs.megamenu.js') }}"></script>
    <script
        src="{{ asset_v('frontend/assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js') }}">
    </script>
    <script src="{{ asset_v('frontend/assets/vendor/jquery-validation/dist/jquery.validate.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/fancybox/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/slick-carousel/slick/slick.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>

    <!-- JS Electro -->
    <script src="{{ asset_v('frontend/assets/js/hs.core.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.countdown.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.header.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.hamburgers.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.unfold.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.focus-state.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.malihu-scrollbar.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.validation.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.fancybox.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.onscroll-animation.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.slick-carousel.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.show-animation.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.go-to.js') }}"></script>
    <script src="{{ asset_v('frontend/assets/js/components/hs.selectpicker.js') }}"></script>

    <script>
        window.cartAddUrl = "{{ route('cart.add.ajax') }}";
    </script>
    <script src="{{ asset_v('frontend/assets/custom/script.js') }}"></script>

    {{-- Notyf --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script> --}}

    <script>
        // Ajax setup
        const csrf = $('meta[name="csrf-token"]').attr('content');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrf
            }
        });

        // Custom Toast Function (SVG Icon)
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');

            // SVG Cross Icon
            const closeSvg =
                `<svg class="toast-close" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="cursor: pointer; opacity: 0.8; flex-shrink: 0;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`;

            toast.innerHTML = `
        <span>${message}</span>
        ${closeSvg}
    `;

            toast.style.cssText = `
        position: fixed;
        top: 10px;
        right: 20px;
        z-index: 99999;
        padding: 12px 16px 12px 20px;
        border-radius: 8px;
        color: #fff;
        background: ${type === 'success' ? '#00884d' : '#dc3545'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 14px;
        max-width: calc(100vw - 40px);
        font-family: sans-serif;
        display: flex;
        align-items: center;
        gap: 12px;
    `;

            document.body.appendChild(toast);

            const autoRemove = setTimeout(function() {
                toast.remove();
            }, 3000);

            toast.querySelector('.toast-close').addEventListener('click', function() {
                clearTimeout(autoRemove);
                toast.remove();
            });
        }
    </script>

    {{-- Laravel Session Alerts --}}
    @if (session('success'))
        <script>
            showToast("{{ session('success') }}", 'success');
        </script>
    @endif

    @if (session('error'))
        <script>
            showToast("{{ session('error') }}", 'error');
        </script>
    @endif
    @if ($errors->any())
        <script>
            showToast(@json($errors->first()), 'error');
        </script>
    @endif

    <!-- JS Plugins Init. -->
    <script>
        $(window).on('load', function() {
            // initialization of HSMegaMenu component
            $('.js-mega-menu').HSMegaMenu({
                event: 'hover',
                direction: 'horizontal',
                pageContainer: $('.container'),
                breakpoint: 767.98,
                hideTimeOut: 0
            });
        });

        $(document).on('ready', function() {
            // initialization of header
            $.HSCore.components.HSHeader.init($('#header'));

            // initialization of animation
            $.HSCore.components.HSOnScrollAnimation.init('[data-animation]');

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'), {
                afterOpen: function() {
                    $(this).find('input[type="search"]').focus();
                }
            });

            // initialization of popups
            $.HSCore.components.HSFancyBox.init('.js-fancybox');

            // initialization of countdowns
            var countdowns = $.HSCore.components.HSCountdown.init('.js-countdown', {
                yearsElSelector: '.js-cd-years',
                monthsElSelector: '.js-cd-months',
                daysElSelector: '.js-cd-days',
                hoursElSelector: '.js-cd-hours',
                minutesElSelector: '.js-cd-minutes',
                secondsElSelector: '.js-cd-seconds'
            });

            // initialization of malihu scrollbar
            $.HSCore.components.HSMalihuScrollBar.init($('.js-scrollbar'));

            // initialization of forms
            $.HSCore.components.HSFocusState.init();

            // initialization of form validation
            $.HSCore.components.HSValidation.init('.js-validate', {
                rules: {
                    confirmPassword: {
                        equalTo: '#signupPassword'
                    }
                }
            });

            // initialization of show animations
            $.HSCore.components.HSShowAnimation.init('.js-animation-link');

            // initialization of fancybox
            $.HSCore.components.HSFancyBox.init('.js-fancybox');

            // initialization of slick carousel
            $.HSCore.components.HSSlickCarousel.init('.js-slick-carousel');

            // initialization of go to
            $.HSCore.components.HSGoTo.init('.js-go-to');

            // initialization of hamburgers
            $.HSCore.components.HSHamburgers.init('#hamburgerTrigger');

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'), {
                beforeClose: function() {
                    $('#hamburgerTrigger').removeClass('is-active');
                },
                afterClose: function() {
                    $('#headerSidebarList .collapse.show').collapse('hide');
                }
            });

            // initialization of unfold component
            $.HSCore.components.HSUnfold.init($('[data-unfold-target]'));

            // initialization of select picker
            $.HSCore.components.HSSelectPicker.init('.js-select');
        });
    </script>


    <script>
        $(document).ready(function() {
            // ✅ Signup Handling
            $('#signup').submit(function(e) {
                e.preventDefault();

                let form = $(this);
                let data = form.serialize();
                let submitBtn = form.find('button[type="submit"]');
                let errorDiv = $('#signupError');
                errorDiv.addClass('d-none').html('');
                submitBtn.prop('disabled', true).text('Creating Account...');

                $.ajax({
                    url: "{{ route('customer.register.submit') }}",
                    type: "POST",
                    data: data,
                    success: function(res) {
                        if (res.status) {
                            window.location.href = res.redirect;
                        }
                    },

                    error: function(xhr) {

                        submitBtn.prop('disabled', false).text('Get Started');

                        console.log('HTTP Status:', xhr.status);
                        console.log('Response:', xhr.responseText);
                        console.log('Response JSON:', xhr.responseJSON);

                        errorDiv.removeClass('d-none');

                        // Laravel Validation Error
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {

                            let msg = '';

                            $.each(xhr.responseJSON.errors, function(key, value) {
                                msg += value[0] + '<br>';
                            });

                            errorDiv.html(msg);

                        }
                        // Laravel Exception / Server Error
                        else if (xhr.responseJSON?.message) {

                            errorDiv.html(xhr.responseJSON.message);

                        }
                        // Other Error
                        else {

                            errorDiv.html(
                                'Something went wrong. Please try again.'
                            );
                        }
                    }
                });
            });
        });
    </script>

    <script>
        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }


        function getCookie(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        $(document).ready(function() {
            let rememberedPhone = getCookie("remember_phone");
            let rememberedPass = getCookie("remember_pass");

            if (rememberedPhone && rememberedPass) {
                $('input[name="phone"]').val(rememberedPhone);
                $('input[name="password"]').val(rememberedPass);
                $('input[name="remember"]').prop('checked', true);
            }

            $('#login').submit(function(e) {
                e.preventDefault();

                let form = $(this);
                let data = form.serialize();
                let submitBtn = form.find('button[type="submit"]');

                let phoneVal = form.find('input[name="phone"]').val();
                let passVal = form.find('input[name="password"]').val();
                let isRememberChecked = form.find('input[name="remember"]').is(':checked');

                $('#loginError').addClass('d-none').html('');
                submitBtn.prop('disabled', true).text('Processing...');

                $.ajax({
                    url: "{{ route('customer.login.submit') }}",
                    type: "POST",
                    data: data,
                    success: function(res) {
                        if (res.status) {
                            if (isRememberChecked) {
                                setCookie("remember_phone", phoneVal, 30);
                                setCookie("remember_pass", passVal, 30);
                            } else {
                                setCookie("remember_phone", "", -1);
                                setCookie("remember_pass", "", -1);
                            }

                            window.location.href = res.redirect;
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).text('Log In');
                        let errors = xhr.responseJSON;

                        $('#loginError').removeClass('d-none');

                        if (errors && errors.errors) {
                            let msg = '';
                            $.each(errors.errors, function(key, value) {
                                msg += value[0] + '<br>';
                            });
                            $('#loginError').html(msg);
                        } else {
                            $('#loginError').html(errors.message || 'Something went wrong');
                        }
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll(
                '#basicsCollapseOne .hs-has-mega-menu, #basicsCollapseOne .hs-has-sub-menu');

            items.forEach(function(item) {
                const submenu = item.querySelector('.hs-mega-menu, .hs-sub-menu');
                if (!submenu) return;

                item.addEventListener('mouseenter', function() {
                    const rect = item.getBoundingClientRect();
                    submenu.style.position = 'fixed';
                    submenu.style.top = 200. top + 'px';
                    submenu.style.left = rect.right +
                        'px';
                    submenu.style.display = 'block';
                    submenu.style.zIndex = 9999;
                });

                item.addEventListener('mouseleave', function() {
                    submenu.style.display = 'none';
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            const drawer = $('#searchDrawer');
            const overlay = $('#searchDrawerOverlay');
            const searchInput = $('#searchDrawerInput');

            // Open search drawer from header or mobile navigation.
            $('#searchClassicInvoker, #mobileSearchInvoker').on('click', function(e) {
                e.preventDefault();

                drawer.addClass('active');
                overlay.addClass('active');
                $('body').addClass('search-drawer-open');

                setTimeout(function() {
                    searchInput.trigger('focus');
                }, 350);
            });

            // Close search drawer.
            function closeSearchDrawer() {
                drawer.removeClass('active');
                overlay.removeClass('active');
                $('body').removeClass('search-drawer-open');
            }

            $('#closeSearchDrawer').on('click', closeSearchDrawer);

            overlay.on('click', closeSearchDrawer);

            // Close drawer using Escape key.
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSearchDrawer();
                }
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const stickyNav = document.getElementById("stickyNavBar");
            if (!stickyNav) return;

            const navTop = stickyNav.offsetTop;

            window.addEventListener("scroll", function() {
                if (window.scrollY > navTop) {
                    stickyNav.classList.add("is-sticky");
                } else {
                    stickyNav.classList.remove("is-sticky");
                }
            });
        });
    </script>

    @stack('footer_script')
</body>

</html>
