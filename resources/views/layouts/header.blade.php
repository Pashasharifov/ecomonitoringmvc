<header class="header">

    <div class="logo-section">
        <div class="main-logo">
            <a href="#" title="Əsas səhifə">
                <img src="{{ asset("images/logo.png") }}">
            </a>
        </div>
        <div class="organization-name">
            <h2 class="mb-5">Azərbaycan Respublikası</h2>
            <h2>Ekologiya və Təbii Sərvətlər Nazirliyi</h2>
        </div>
        <div class="logo-divider"></div>
        <div class="system-name">
            <div class="system-subtitle">RƏQƏMSAL EKOLOGİYA İNFORMASİYA SİSTEMİ</div>
            <div class="system-title">EKOLOJİ MONİTORİNG SİSTEMİ</div>
        </div>
    </div>

    <div class="user-section">
{{--        <button class="btn-action notification-button" style="background: none; border: none;">--}}
{{--            <i class="material-icons">notifications_none</i>--}}
{{--            <span class="notification-indicator" style="display: none;"></span></button>--}}
        <div class="user-profile-wrapper">
            <div class="user-info" style="text-align: right; margin-right: 10px;">
                <div style="font-size: 14px; color: #666;">
                    {{ auth()->user()->first_name . auth()->user()->last_name }}
                </div>
                <div style="font-size: 11px; color: #999;">{{ auth()->user()->role }}</div>
            </div>
            <div class="user-avatar">
                <img src="{{ asset("images/avatar.png") }}">
            </div>
        </div>

        <!-- User Dropdown -->
        <div class="user-dropdown" id="userDropdown">
            <div class="user-dropdown-header">
                <p class="user-dropdown-name"> {{ auth()->user()->first_name . auth()->user()->last_name }} </p>
                <p class="user-dropdown-role">{{ auth()->user()->role }}</p>
            </div>
            <div class="user-dropdown-menu">
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="user-dropdown-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 12px 16px; display: flex; align-items: center; color: inherit;">
                        <i class="material-icons" style="margin-right: 8px;">logout</i>
                        Hesabdan çıxış
                    </button>
                </form>
            </div>
        </div>

        <div class="notification-dropdown" id="notificationDropdown">
            <div class="notification-header">
                <h4>Bildirişlər</h4>
                <span class="notification-badge">Yeni yoxdur</span>
            </div>
        </div>
    </div>
</header>
