<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', __('messages.app_name'))</title>
    <!-- hreflang SEO tags -->
    <link rel="alternate" hreflang="fr"
        href="{{ url('/fr' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <link rel="alternate" hreflang="en"
        href="{{ url('/en' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <link rel="alternate" hreflang="x-default"
        href="{{ url('/fr' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <!-- Fav Icon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-png" />
    <!-- Google Fonts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700,800,900%7CSpartan%3A400%2C500%2C600%2C700%2C800%2C900%7CInter%3A300%2C400%2C500%2C600%2C700%2C800%2C900&subset=latin%2Clatin-ext"
        type="text/css" media="all" />
    <!-- Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.fancybox.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/icomoon.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/flexslider.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css" media="all" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/scss/elements/theme-css.css') }}" type="text/css"
        media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/woocommerce-layout.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/woocommerce.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('build/assets/custom.css') }}" type="text/css" media="all" />
    @yield('extra_styles')
    <style>
        /* Ensure footer sticks to bottom and page fills viewport */
        html,
        body {
            height: 100%;
        }

        #page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #wrapper_full {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
        }

        #content {
            flex: 1 0 auto;
        }

        .footer_area {
            flex-shrink: 0;
        }
    </style>
</head>

<body class="home theme-creote page-home-default-one">
    <div id="page" class="page_wapper hfeed site">
        <div id="wrapper_full" class="content_all_warpper">
            <!-- Preloader -->
            <div class="preloader-wrap">
                <div class="preloader" style="background-image: url({{ asset('assets/images/preloader.gif') }})"></div>
                <div class="overlay"></div>
            </div>
            <!-- Header -->

            @include('partials.header')

            <!-- Page Content -->
            <div id="content" class="site-content">
                @yield('content')
            </div>

            <!-- Footer -->
            @include('components.footer')
        </div>

        <!-- Mobile Menu -->
        <div class="crt_mobile_menu">
            <div class="menu-backdrop"></div>
            <nav class="menu-box">
                <div class="close-btn">
                    <i class="icon-close"></i>
                </div>
                <form role="search" method="get" action="#">
                    <input type="search" class="search" placeholder="{{ __('messages.search_placeholder') }}" />
                    <button type="submit" class="sch_btn">
                        <i class="icon-search"></i>
                    </button>
                </form>
                <div class="menu-outer"></div>
            </nav>
        </div>

        <!-- Search Popup -->
        <div id="search-popup" class="search-popup">
            <div class="close-search">
                <i class="fa fa-times"></i>
            </div>
            <div class="popup-inner">
                <div class="overlay-layer"></div>
                <div class="search-form">
                    <fieldset>
                        <form role="search" method="get" action="#">
                            <input type="search" class="search"
                                placeholder="{{ __('messages.search_placeholder') }}" />
                            <button type="submit" class="sch_btn">
                                <i class="icon-search"></i>
                            </button>
                        </form>
                    </fieldset>
                </div>
            </div>
        </div>

        <!-- Back to top -->
        <div class="prgoress_indicator">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
    </div>

    <!-- Scripts -->
    <script type="text/javascript" src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.fancybox.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.flexslider-min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/owl.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/swiper.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/isotope.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/countdown.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/simpleParallax.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/appear.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.countTo.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/sharer.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/validation.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA-CE0deH3Jhj6GN4YvdCFZS7DpbXexzGU"></script>
    <script src="{{ asset('assets/js/gmaps.js') }}"></script>
    <script src="{{ asset('assets/js/map-helper.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/creote-extension.js') }}"></script>
    <script>
        (function() {
            const header = document.querySelector("header.header_default.style_three");
            if (!header) return;

            const topbarHours = header.querySelector(".mobile_topbar_hours");
            const topbarDays = header.querySelector(".mobile_topbar_days");
            const topbarPhone = header.querySelector(".mobile_topbar_phone");

            const hoursSrc = header.querySelector(".header_mid_info .mid_content .text h4");
            const ps = header.querySelectorAll(".header_mid_info .mid_content .text p");
            const daysSrc = ps.length > 0 ? ps[0] : null;
            const phoneSrc = ps.length > 1 ? ps[1] : null;

            if (hoursSrc && topbarHours) topbarHours.textContent = hoursSrc.textContent.trim();
            if (daysSrc && topbarDays) topbarDays.textContent = daysSrc.textContent.trim();

            if (phoneSrc && topbarPhone) {
                const raw = phoneSrc.textContent.trim();
                const tel = raw.replace(/[^0-9+]/g, "");
                if (tel) topbarPhone.setAttribute("href", `tel:${tel}`);
                if (raw) topbarPhone.setAttribute("aria-label", `Call us at ${raw}`);
            }
        })();
    </script>
    @yield('extra_scripts')

    <!-- Language Switcher JS -->
    <script>
        (function() {
            'use strict';

            const SUPPORTED_LOCALES = ['en', 'fr'];
            // Base path from Laravel (e.g. "/pr/public" or "")
            const BASE_URL = '{{ rtrim(url('/'), '/') }}';
            const basePath = new URL(BASE_URL).pathname.replace(/\/+$/, '');

            /**
             * Get the current locale from the URL path (after the base path).
             */
            function getCurrentLocale() {
                let path = window.location.pathname;
                // Strip the base path to get the app-relative path
                if (basePath && path.startsWith(basePath)) {
                    path = path.substring(basePath.length);
                }
                const segments = path.split('/').filter(Boolean);
                if (segments.length > 0 && SUPPORTED_LOCALES.includes(segments[0])) {
                    return segments[0];
                }
                return '{{ app()->getLocale() }}';
            }

            /**
             * Build a new URL with the target locale prefix.
             */
            function buildLocalizedUrl(targetLocale) {
                const currentLocale = getCurrentLocale();
                let path = window.location.pathname;

                // Strip the base path
                let relative = path;
                if (basePath && path.startsWith(basePath)) {
                    relative = path.substring(basePath.length);
                }

                // Replace the locale segment
                if (relative.startsWith('/' + currentLocale)) {
                    relative = '/' + targetLocale + relative.substring(('/' + currentLocale).length);
                } else {
                    relative = '/' + targetLocale + relative;
                }

                // Clean up trailing slashes
                relative = relative.replace(/\/+$/, '') || '/';

                return window.location.origin + basePath + relative + window.location.search;
            }

            /**
             * Apply translations to all elements with data-i18n attributes.
             */
            function applyTranslations(translations) {
                document.querySelectorAll('[data-i18n]').forEach(function(el) {
                    const key = el.getAttribute('data-i18n');
                    const parts = key.split('.');
                    let value = translations;

                    for (let i = 0; i < parts.length; i++) {
                        if (value && typeof value === 'object' && parts[i] in value) {
                            value = value[parts[i]];
                        } else {
                            value = null;
                            break;
                        }
                    }

                    if (value && typeof value === 'string') {
                        // If element supports placeholder attribute (input, textarea), update it
                        if (el.hasAttribute && el.hasAttribute('placeholder')) {
                            el.setAttribute('placeholder', value);
                        } else if (el.tagName === 'INPUT') {
                            // input elements (buttons / submits)
                            if (el.type === 'submit' || el.type === 'button') {
                                el.value = value;
                            } else {
                                el.value = value;
                            }
                        } else {
                            // default to updating visible text
                            el.textContent = value;
                        }
                    }
                });
            }

            /**
             * Switch language via AJAX and apply translations in-place.
             */
            function switchLanguage(targetLocale) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(BASE_URL + '/api/language/switch', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            locale: targetLocale
                        }),
                    })
                    .then(function(response) {
                        return response.json();
                    })
                    .then(function(data) {
                        if (!data || !data.success) return;

                        // Apply translations to DOM nodes annotated with data-i18n
                        applyTranslations(data.translations || {});

                        // Update document lang attribute
                        const locale = data.locale || targetLocale;
                        document.documentElement.lang = locale;

                        // Update URL (history) to reflect locale without full reload
                        const newUrl = buildLocalizedUrl(locale);
                        window.history.pushState({
                            locale: locale
                        }, '', newUrl);

                        // Update anchors and form actions to include locale prefix
                        document.querySelectorAll('a[href^="/"]').forEach(a => {
                            const href = a.getAttribute('href');
                            if (!href) return;
                            if (/^\/(en|fr)\//.test(href)) {
                                a.setAttribute('href', href.replace(/^\/(en|fr)\//, `/${locale}/`));
                            } else {
                                a.setAttribute('href', `/${locale}${href}`);
                            }
                        });
                        document.querySelectorAll('form[action^="/"]').forEach(f => {
                            const action = f.getAttribute('action');
                            if (!action) return;
                            if (/^\/(en|fr)\//.test(action)) {
                                f.setAttribute('action', action.replace(/^\/(en|fr)\//, `/${locale}/`));
                            } else {
                                f.setAttribute('action', `/${locale}${action}`);
                            }
                        });

                        // Update any alternate hreflang links
                        document.querySelectorAll('link[rel="alternate"]').forEach(link => {
                            const href = link.getAttribute('href');
                            if (!href) return;
                            link.setAttribute('href', href.replace(/^\/(en|fr)\//, `/${locale}/`));
                        });

                        // Update language toggle buttons so they flip to the opposite locale
                        try {
                            const newTarget = locale === 'en' ? 'fr' : 'en';
                            document.querySelectorAll('.lang-switch-btn').forEach(btn => {
                                btn.setAttribute('data-locale', newTarget);
                                const span = btn.querySelector('span');
                                if (span) span.textContent = newTarget.toUpperCase();
                            });
                        } catch (e) {
                            console.warn('Failed to update language toggle buttons', e);
                        }

                        // Repopulate selects for service brands/types if translations provided
                        try {
                            const svc = data.translations && data.translations.service;
                            if (svc) {
                                const repop = (key, selector) => {
                                    const items = svc[key];
                                    if (!items) return;
                                    document.querySelectorAll(selector).forEach(select => {
                                        const current = select.value;
                                        select.innerHTML = '';
                                        Object.entries(items).forEach(([val, label]) => {
                                            const opt = document.createElement('option');
                                            opt.value = val;
                                            opt.textContent = label;
                                            select.appendChild(opt);
                                        });
                                        if (current) select.value = current;
                                    });
                                };
                                repop('brands', 'select[name="brand"]');
                                repop('types', 'select[name="type"]');
                            }
                        } catch (e) {
                            console.warn('Failed to repopulate selects', e);
                        }
                    })
                    .catch(function(error) {
                        console.error('Language switch failed:', error);
                        // Fallback: perform a full redirect
                        window.location.href = buildLocalizedUrl(targetLocale);
                    });
            }

            // Bind click event to all language switcher buttons (desktop + mobile)
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.lang-switch-btn').forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        var targetLocale = this.getAttribute('data-locale');
                        switchLanguage(targetLocale);
                    });
                });
            });

            // Handle browser back/forward
            window.addEventListener('popstate', function(event) {
                if (event.state && event.state.locale) {
                    switchLanguage(event.state.locale);
                } else {
                    window.location.reload();
                }
            });
        })();
    </script>

    <!-- Cookie Consent -->
    @include('components.cookie-consent')
</body>

</html>
