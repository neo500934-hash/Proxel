<div class="header_area" id="header_contents">
    <header class="header header_default style_three">
        <div class="mobile_topbar">
            <div class="medium-container">
                <div class="mobile_topbar_inner">
                    <div class="navbar_togglers hamburger_menu color_white">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                    </div>
                    <div class="mobile_topbar_text">
                        <span class="mobile_topbar_hours"
                            data-i18n="messages.hours_range">{{ __('messages.hours_range') }}</span>
                        {{-- <span class="mobile_topbar_sep">|</span> --}}
                        <span class="mobile_topbar_days"
                            data-i18n="messages.monday_friday">{{ __('messages.monday_friday') }}</span>
                    </div>
                    <a class="mobile_topbar_phone" href="tel:+15147048045" aria-label="{{ __('messages.call_us') }}">
                        <i class="icon-phone-call"></i>
                    </a>
                    @php
                        $otherLocaleMobile = app()->getLocale() === 'fr' ? 'en' : 'fr';
                    @endphp
                    <a href="#" class="lang-switcher-mobile lang-switch-btn"
                        data-locale="{{ $otherLocaleMobile }}"
                        style="display:inline-flex; align-items:center; gap:4px; padding:4px 10px; cursor:pointer; text-decoration:none; background:#fff; border-radius:4px; margin-left:8px;">
                        @if ($otherLocaleMobile === 'en')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 25" width="24" height="15"
                                style="border-radius:2px;">
                                <rect width="40" height="25" fill="#fff" />
                                <rect width="10" height="25" fill="#FF0000" />
                                <rect x="30" width="10" height="25" fill="#FF0000" />
                                <path d="M20 4l-1.5 4.5H15l3 2.5-1 4L20 13l3 2-1-4 3-2.5h-3.5z" fill="#FF0000" />
                            </svg>
                            <span style="font-weight:700; color:#333; font-size:11px;">EN</span>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 25" width="24" height="15"
                                style="border-radius:2px;">
                                <rect width="40" height="25" fill="#003DA5" />
                                <rect y="10.5" width="40" height="4" fill="#fff" />
                                <rect x="18" width="4" height="25" fill="#fff" />
                                <g fill="#fff" transform="translate(9,5.5) scale(.35)">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                </g>
                                <g fill="#fff" transform="translate(26,5.5) scale(.35)">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                </g>
                                <g fill="#fff" transform="translate(9,16) scale(.35)">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                </g>
                                <g fill="#fff" transform="translate(26,16) scale(.35)">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                </g>
                            </svg>
                            <span style="font-weight:700; color:#333; font-size:11px;">FR</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
        <div class="header_mid">
            <div class="medium-container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-2 col-md-12">
                        <div class="logo mid_logo_icon">
                            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="logo_mid">
                                <img src="{{ asset('assets/images/logo-wide.png') }}"
                                    alt="{{ __('messages.app_name') }}" class="logo_default" />
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 header_mid_info">
                        <div class="row">
                            <div class="col-lg-4 d-none d-lg-block same_column hidden-sm"></div>
                            <div class="col-6 col-lg-4 same_column">
                                <div class="mid_content one">
                                    <span class="icon-deadline mid_icon"></span>
                                    <div class="text">
                                        <h4 data-i18n="messages.hours_range">{{ __('messages.hours_range') }}</h4>
                                        <p data-i18n="messages.monday_friday">{{ __('messages.monday_friday') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 same_column">
                                <div class="mid_content one">
                                    <span class="icon-24-hours mid_icon"></span>
                                    <div class="text">
                                        <h4 data-i18n="messages.contact_number">{{ __('messages.contact_number') }}</h4>
                                        <p>+15147048045</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar_outer mod_btn_enable get_sticky_header">
            <div class="medium-container">
                <div class="row align-items-center">
                    <div class="col-lg-12 menu_column">
                        <div class="navbar_togglers hamburger_menu">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                        <div class="header_content_collapse">
                            <div class="header_menu_box">
                                <div class="navigation_menu">
                                    @php
                                        $otherLocale = app()->getLocale() === 'fr' ? 'en' : 'fr';
                                    @endphp
                                    <ul id="myNavbar" class="navbar_nav">
                                        <li class="menu-item nav-item">
                                            <a href="#" id="lang-switcher" class="nav-link lang-switch-btn"
                                                data-locale="{{ $otherLocale }}"
                                                style="display:inline-flex; align-items:center; gap:6px; padding:6px 14px; cursor:pointer; text-decoration:none;">
                                                @if ($otherLocale === 'en')
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 25"
                                                        width="28" height="18"
                                                        style="border-radius:3px; box-shadow:0 1px 3px rgba(0,0,0,.2);">
                                                        <rect width="40" height="25" fill="#fff" />
                                                        <rect width="10" height="25" fill="#FF0000" />
                                                        <rect x="30" width="10" height="25" fill="#FF0000" />
                                                        <path d="M20 4l-1.5 4.5H15l3 2.5-1 4L20 13l3 2-1-4 3-2.5h-3.5z"
                                                            fill="#FF0000" />
                                                    </svg>
                                                    <span
                                                        style="font-weight:700; color:#fff; font-size:13px;">EN</span>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 25"
                                                        width="28" height="18"
                                                        style="border-radius:3px; box-shadow:0 1px 3px rgba(0,0,0,.2);">
                                                        <rect width="40" height="25" fill="#003DA5" />
                                                        <rect y="10.5" width="40" height="4"
                                                            fill="#fff" />
                                                        <rect x="18" width="4" height="25" fill="#fff" />
                                                        <g fill="#fff" transform="translate(9,5.5) scale(.35)">
                                                            <path
                                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                                        </g>
                                                        <g fill="#fff" transform="translate(26,5.5) scale(.35)">
                                                            <path
                                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                                        </g>
                                                        <g fill="#fff" transform="translate(9,16) scale(.35)">
                                                            <path
                                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                                        </g>
                                                        <g fill="#fff" transform="translate(26,16) scale(.35)">
                                                            <path
                                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                                        </g>
                                                    </svg>
                                                    <span
                                                        style="font-weight:700; color:#fff; font-size:13px;">FR</span>
                                                @endif
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item active">
                                            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                                                class="nav-link">
                                                <span data-i18n="messages.home">{{ __('messages.home') }}</span>
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item">
                                            <a href="#" class="nav-link">
                                                <span data-i18n="messages.about">{{ __('messages.about') }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>
