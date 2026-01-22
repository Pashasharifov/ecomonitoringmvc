
<aside class="sidebar">
    <!-- Icon Menu (Sol tərəf) -->
    <div class="sidebar-icons">
        <a href="#" class="icon-item" data-menu="gifas">
            <i class="material-icons">layers</i>
            <span class="tooltip">EKOLOJI MONITORING</span>
        </a>
    </div>

    <!-- Submenu Panel (Sağ tərəf) -->
    <div class="sidebar-submenu-panel" id="submenuPanel">
        <div class="submenu-header">
            EKOLOJİ MONİTORİNG SİSTEMİ
        </div>
        <div class="submenu-content">
            @if(auth()->user()->role === "admin")
            <div class="submenu-section">
                <h4 class="submenu-title" onclick="toggleSubmenu(this)">
                    <i class="material-icons">remove</i>
                    ADMİN
                    <i class="material-icons submenu-arrow">expand_less</i>
                </h4>
                <div class="submenu-items" style="display: block;">
                    <a href="{{ route("companies.index") }}" class="submenu-item"> ŞİRKƏTLƏR </a>
                    <a href="{{ route("users.index") }}" class="submenu-item"> ƏMƏKDAŞLAR </a>
                    <a href="{{ route("notifications.index") }}" class="submenu-item"> BİLDİRİŞLƏR </a>
                    <div class="nested-submenu-section">
                        <h5 class="nested-submenu-title" onclick="toggleSubmenu(this)">
                            <i class="material-icons">chevron_right</i>
                            SORAQÇALAR
                            <i style="visibility: hidden" class="material-icons submenu-arrow">expand_more</i>
                        </h5>
                        <div class="submenu-items nested-items" style="display: none;">
                            <a href="{{ route("waste-types.index") }}" class="submenu-item"> TULLANTI NÖVLƏRİ </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="submenu-section">
                <h4 class="submenu-title" onclick="toggleSubmenu(this)">
                    <i class="material-icons">remove</i>
                    KATALOQ
                    <i class="material-icons submenu-arrow">expand_more</i>
                </h4>
                <div class="submenu-items" style="display: none;">
                    <a href="{{ route("cars.index") }}" class="submenu-item"> AVTOMOBİLLƏR </a>
                    <a href="{{ route("organizations.index") }}" class="submenu-item"> TƏŞKİLATLAR </a>
                    <a href="{{ route("utilizers.index") }}" class="submenu-item"> UTİLİZATORLAR </a>
                </div>
            </div>
            <div class="submenu-section">
                <h4 class="submenu-title" onclick="toggleSubmenu(this)">
                    <i class="material-icons">remove</i>
                    ƏMƏLİYYATLAR
                    <i class="material-icons submenu-arrow">expand_more</i>
                </h4>
                <div class="submenu-items" style="display: none;">
                    <a href="{{ route("orders.index") }}" class="submenu-item"> TOPLAMA ƏMRLƏRİ </a>
                    <a href="{{ route("deliveries.index") }}" class="submenu-item"> TƏHVİL </a>
                    <a href="{{ route("actions.index") }}" class="submenu-item"> XİDMƏTƏ BAŞLAMA HƏRƏKƏTLƏRİ </a>
                    <a href="#" class="submenu-item"> SOS ÇAĞIRIŞLARI </a>
                </div>
            </div>
        </div>
    </div>
</aside>
