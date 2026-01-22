//var site_url = 'https://gifas-reis.etsn.az';
var site_url = 'https://test-gifas-reis.etsn.az';
//var site_url = 'http://localhost/gifas/public';

// Global dÉ™yiÅŸÉ™nlÉ™r
let currentActiveMenu = null;

// DOM hazÄ±r olduqda baÅŸlayacaq funksiyalar
$(document).ready(function() {
    initializeSidebar();
    initializeSearch();
    initializeUserDropdown();
    initializeNotifications();
    initializeFormValidations();
    initializeTableFeatures();
    initializeFilterModal();
    initializeDetailPage();
    setupMobileResponsiveness();
});





// User hover card functionality
$(document).ready(function() {
    let hoverTimeout;

    // Show on hover
    $('.userInfoCard').on('mouseenter', function() {
        clearTimeout(hoverTimeout);
        $(this).find('.userHoverCard').addClass('show');
    });

    // Hide on leave with delay
    $('.userInfoCard').on('mouseleave', function() {
        hoverTimeout = setTimeout(() => {
            $(this).find('.userHoverCard').removeClass('show');
        }, 300);
    });

    // Keep visible when hovering the card itself
    $('.userHoverCard').on('mouseenter', function() {
        clearTimeout(hoverTimeout);
    });

    $('.userHoverCard').on('mouseleave', function() {
        hoverTimeout = setTimeout(() => {
            $(this).removeClass('show');
        }, 300);
    });
});




// Sidebar idarÉ™etmÉ™si
function initializeSidebar() {
    // Sidebar'Ä± baÄŸlÄ± vÉ™ziyyÉ™tdÉ™ baÅŸlat
    $('.sidebar').removeClass('expanded');
    $('.sidebar-submenu-panel').removeClass('active');
    $('.main-content').removeClass('expanded');

    // Icon menyularÄ±n click handler'larÄ±
    $('.icon-item[data-menu]').on('click', function(e) {
        e.preventDefault();
        handleIconMenuClick($(this));
    });

    updateCollapseButton('collapsed');
}

function handleIconMenuClick($element) {
    const menuType = $element.data('menu');

    // Eyni menyuya tÄ±klanÄ±rsa baÄŸla
    if (currentActiveMenu === menuType) {
        closeSidebar();
        return;
    }

    // Aktiv vÉ™ziyyÉ™ti yenilÉ™
    $('.icon-item').removeClass('active');
    $element.addClass('active');

    currentActiveMenu = menuType;

    // Sidebar'Ä± aÃ§ vÉ™ mÉ™zmunu yÃ¼klÉ™
    openSidebar();
    loadSubmenuContent(menuType);
}

function openSidebar() {
    $('.sidebar').addClass('expanded');
    $('.sidebar-submenu-panel').addClass('active');
    $('.main-content').addClass('expanded');
    updateCollapseButton('expanded');
}

function closeSidebar() {
    $('.sidebar').removeClass('expanded');
    $('.sidebar-submenu-panel').removeClass('active');
    $('.main-content').removeClass('expanded');
    $('.icon-item').removeClass('active');

    currentActiveMenu = null;
    updateCollapseButton('collapsed');
}

function updateCollapseButton(state) {
    const $collapseBtn = $('[data-menu="collapse"]');
    const $icon = $collapseBtn.find('i');
    const $tooltip = $collapseBtn.find('.tooltip');

    if (state === 'expanded') {
        $icon.text('expand_less');
        $tooltip.text('BaÄŸla');
    } else {
        $icon.text('expand_more');
        $tooltip.text('AÃ§');
    }
}

// Submenu mÉ™zmunu yÃ¼klÉ™nnmÉ™si - SÉ™lahiyyÉ™t yoxlamasÄ± ilÉ™
function loadSubmenuContent(menuType) {
    const $submenuContent = $('.submenu-content');
    const $submenuHeader = $('.submenu-header');

    const menuConfigs = {
        'gifas': {
            header: 'Geoloji Ä°nformasiya Alt Sistemi',
            content: generateCategoryWithPermissionCheck('Kataloqlar', [
                {
                    name: 'SiyahÄ±',
                    url: site_url + '/kataloq/list',
                    permissions: ['kataloq.bax']
                },
            ]) + generateCategoryWithPermissionCheck('MÃ¼raciÉ™tlÉ™r', [
                {
                    name: 'SiyahÄ±',
                    url: site_url + '/muraciet/list',
                    permissions: ['muraciet.bax']
                },
            ])
        },
        'soraqcalar': {
            header: 'SoraqÃ§alar',
            content: generateCategoryWithPermissionCheck('SoraqÃ§alar', [
                {
                    name: 'Rollar',
                    url: site_url + '/soraqcalar/settings/roles',
                    permissions: ['rol.yarad', 'rol.redakte', 'rol.sil', 'rol.selahiyyet.teyin']
                },
                {
                    name: 'SÉ™lahiyyÉ™tlÉ™r',
                    url: site_url + '/soraqcalar/settings/permissions',
                    permissions: ['selahiyyet.yarad', 'selahiyyet.sil']
                },
                {
                    name: 'Ä°stifadÉ™Ã§ilÉ™r',
                    url: site_url + '/soraqcalar/settings/users',
                    permissions: ['istifadeci.bax', 'istifadeci.rol.teyin']
                },
                {
                    name: 'Ä°stiqamÉ™tlÉ™r',
                    url: site_url + '/soraqcalar/istiqamet-adi/list',
                    permissions: ['istiqamet.yarad', 'istiqamet.redakte', 'istiqamet.sil']
                },
                {
                    name: 'MÃ¼É™lliflÉ™r',
                    url: site_url + '/soraqcalar/muellif-adi/list',
                    permissions: ['muellif.yarad', 'muellif.redakte', 'muellif.sil']
                },
                {
                    name: 'Hesabatlar',
                    url: site_url + '/soraqcalar/hesabat-adi/list',
                    permissions: ['hesabat.yarad', 'hesabat.redakte', 'hesabat.sil']
                },
                {
                    name: 'TÉ™ÅŸkilatlar',
                    url: site_url + '/soraqcalar/teskilat-adi/list',
                    permissions: ['teskilat.yarad', 'teskilat.redakte', 'teskilat.sil']
                },
                {
                    name: 'ÆrazilÉ™r',
                    url: site_url + '/soraqcalar/erazi-adi/list',
                    permissions: ['erazi.yarad', 'erazi.redakte', 'erazi.sil']
                },
                {
                    name: 'Fayl adlarÄ±',
                    url: site_url + '/soraqcalar/fayl-adi/list',
                    permissions: ['fayl.yarad', 'fayl.redakte', 'fayl.sil']
                },
            ])
        },
    };

    if (menuConfigs[menuType]) {
        $submenuHeader.html(menuConfigs[menuType].header);
        $submenuContent.html(menuConfigs[menuType].content);

        // Submenu toggle handler'Ä±nÄ± yenidÉ™n É™lavÉ™ et
        $('.submenu-title').off('click').on('click', function() {
            toggleSubmenu($(this));
        });
    }
}

// SÉ™lahiyyÉ™t yoxlamasÄ± ilÉ™ kateqoriya yaratma
function generateCategoryWithPermissionCheck(title, items) {
    // SÉ™lahiyyÉ™ti olan itemlÉ™ri filter et
    const allowedItems = items.filter(item => {
        if (!item.permissions || item.permissions.length === 0) {
            return true; // SÉ™lahiyyÉ™t tÉ™lÉ™bi yoxdursa, gÃ¶stÉ™r
        }
        // Æn azÄ± bir sÉ™lahiyyÉ™ti varsa, itemÄ± gÃ¶stÉ™r
        return hasAnyPermission(item.permissions);
    });

    // ÆgÉ™r heÃ§ bir item gÃ¶rÃ¼nmÃ¼rsÉ™, kateqoriyanÄ± da gÃ¶stÉ™rmÉ™
    if (allowedItems.length === 0) {
        return '';
    }

    const itemsHTML = allowedItems.map(item =>
        `<a href="${item.url}" class="submenu-item ${item.active ? 'active' : ''}">${item.name}</a>`
    ).join('');

    return `
        <div class="submenu-section">
            <h4 class="submenu-title">
                <i class="material-icons">remove</i>
                ${title}
                <i class="material-icons submenu-arrow">expand_less</i>
            </h4>
            <div class="submenu-items" style="display: block;">
                ${itemsHTML}
            </div>
        </div>
    `;
}

// KÃ¶hnÉ™ generateSubmenuHTML funksiyasÄ±nÄ± da saxlayaq (uyÄŸunluq Ã¼Ã§Ã¼n)
function generateSubmenuHTML(title, items) {
    const itemsHTML = items.map(item =>
        `<a href="${item.url}" class="submenu-item ${item.active ? 'active' : ''}">${item.name}</a>`
    ).join('');

    return `
        <div class="submenu-section">
            <h4 class="submenu-title">
                <i class="material-icons">remove</i>
                ${title}
                <i class="material-icons submenu-arrow">expand_less</i>
            </h4>
            <div class="submenu-items" style="display: block;">
                ${itemsHTML}
            </div>
        </div>
    `;
}

function toggleSubmenu(element) {
    const submenuItems = element.nextElementSibling;
    const arrow = element.querySelector('.submenu-arrow');
    const chevron = element.querySelector('i.material-icons:first-child');

    if (submenuItems.style.display === 'none' || submenuItems.style.display === '') {
        submenuItems.style.display = 'block';
        arrow.textContent = 'expand_less';
        if (chevron && chevron.textContent === 'chevron_right') {
            element.classList.add('open');
        }
    } else {
        submenuItems.style.display = 'none';
        arrow.textContent = 'expand_more';
        if (chevron && chevron.textContent === 'chevron_right') {
            element.classList.remove('open');
        }
    }
}

// AxtarÄ±ÅŸ funksiyalarÄ±
// AxtarÄ±ÅŸÓ˜ funksiyalarÓ˜
function initializeSearch() {
    const $searchInput = $('#searchInput');
    const $searchDropdown = $('#searchDropdown');
    let searchTimeout;

    $searchInput.on('input', function() {
        const query = $(this).val().trim();

        clearTimeout(searchTimeout);

        if (query.length >= 2) {
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        } else {
            $searchDropdown.removeClass('show');
        }
    });

    // KÉ™nara tÄ±klandÄ±qda dropdown'u baÄŸla
    $(document).on('click', function(e) {
        if (!$searchInput.is(e.target) && !$searchDropdown.is(e.target) &&
            !$searchDropdown.has(e.target).length) {
            $searchDropdown.removeClass('show');
        }
    });

    // AxtarÄ±ÅŸ nÉ™ticÉ™si tÄ±klama
    $searchDropdown.on('click', '.search-dropdown-item', function() {
        const link = $(this).data('link');
        if (link && link !== '#') {
            window.location.href = link;
        }
    });
}

function performSearch(query) {
    const $searchDropdown = $('#searchDropdown');

    // Loading gÃ¶stÉ™r
    $searchDropdown.html('<div class="search-loading">AxtarÄ±lÄ±r...</div>');
    $searchDropdown.addClass('show');

    // Backend-É™ AJAX call
    $.ajax({
        url: site_url + '/global-search',
        method: 'GET',
        data: { q: query },
        success: function(results) {
            displaySearchResults(results, query);
        },
        error: function() {
            $searchDropdown.html('<div class="search-no-results">AxtarÄ±ÅŸ xÉ™tasÄ±</div>');
            $searchDropdown.addClass('show');
        }
    });
}

function displaySearchResults(results, query) {
    const $searchDropdown = $('#searchDropdown');

    if (results.length === 0) {
        $searchDropdown.html('<div class="search-no-results">NÉ™ticÉ™ tapÄ±lmadÄ±</div>');
    } else {
        const resultsHTML = results.map(result => `
            <div class="search-dropdown-item" data-link="${result.link}">
                <div class="search-item-title">${highlightText(result.head, query)}</div>
                <div class="search-item-subtitle">${highlightText(result.body, query)}</div>
            </div>
        `).join('');

        $searchDropdown.html(resultsHTML);
    }

    $searchDropdown.addClass('show');
}



function highlightText(text, query) {
    if (!query) return text;
    const regex = new RegExp(`(${query})`, 'gi');
    return text.replace(regex, '<span class="search-item-highlight">$1</span>');
}

// Ä°stifadÉ™Ã§i dropdown'u
function initializeUserDropdown() {
    $('.user-profile-wrapper').on('click', function(e) {
        e.stopPropagation();
        $('#userDropdown').toggleClass('show');
        $('#notificationDropdown').removeClass('show');
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.user-profile-wrapper, #userDropdown').length) {
            $('#userDropdown').removeClass('show');
        }
    });
}

// BildiriÅŸlÉ™r - TÆZÆDÆN YAZILMIÅ
function initializeNotifications() {
    const $notificationBtn = $('.btn-action').has('.material-icons:contains("notifications_none")');

    if ($notificationBtn.length) {
        $notificationBtn.addClass('notification-button');
        $notificationBtn.append('<span class="notification-indicator"></span>');

        // BildiriÅŸ dropdown HTML'ini É™lavÉ™ et
        $('.user-section').append(getNotificationDropdownHTML());

        // Notification button click
        $notificationBtn.on('click', function(e) {
            e.stopPropagation();
            $('#notificationDropdown').toggleClass('show');
            $('#userDropdown').removeClass('show');
        });

        // KÉ™nara tÄ±klandÄ±qda dropdown'u baÄŸla
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.notification-button, #notificationDropdown').length) {
                $('#notificationDropdown').removeClass('show');
            }
        });

        // Notification item click - ÆSAS BUG BURADA Ä°DÄ°
        $(document).on('click', '.notification-item', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Notification item clicked!'); // Debug Ã¼Ã§Ã¼n
            openNotificationModal($(this));
        });

        // Modal close handlers
        $(document).on('click', '.notification-modal-close, .btn-modal-ok', function(e) {
            e.preventDefault();
            closeNotificationModal();
        });

        $(document).on('click', '#notificationModal', function(e) {
            if (e.target === this) {
                closeNotificationModal();
            }
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#notificationModal').hasClass('show')) {
                closeNotificationModal();
            }
        });
    }

    updateNotificationCount();
}

function getNotificationDropdownHTML() {
    return `
        <div class="notification-dropdown" id="notificationDropdown">
            <div class="notification-header">
                <h4>BildiriÅŸlÉ™r</h4>
                <span class="notification-badge">0 yeni</span>
            </div>
        </div>
    `;
}

function getNotificationDropdownHTML_full() {
    return `
        <div class="notification-dropdown" id="notificationDropdown">
            <div class="notification-header">
                <h4>BildiriÅŸlÉ™r</h4>
                <span class="notification-badge">0 yeni</span>
            </div>
            <div class="notification-content">
                <div class="notification-item unread" data-id="1" data-title="Yeni meÅŸÉ™-baÄŸ mÃ¼qavilÉ™si tÉ™sdiqlÉ™ndi" data-content="MAB00000132 nÃ¶mrÉ™li meÅŸÉ™-baÄŸ mÃ¼qavilÉ™si tÉ™sdiqlÉ™ndi vÉ™ qÃ¼vvÉ™yÉ™ minib. MÃ¼qavilÉ™ mÃ¼ddÉ™ti 25 ildir vÉ™ É™razisi 2.5 hektardÄ±r. MÃ¼qavilÉ™ sahibi: SABÄ°T MÃœTÆLLÄ°M OÄLU HEYDÆROV" data-time="5 dÉ™qiqÉ™ É™vvÉ™l" data-type="info">
                    <div class="notification-icon">
                        <i class="material-icons">info</i>
                    </div>
                    <div class="notification-text">
                        <p>Yeni meÅŸÉ™-baÄŸ mÃ¼qavilÉ™si tÉ™sdiqlÉ™ndi</p>
                        <span class="notification-time">5 dÉ™qiqÉ™ É™vvÉ™l</span>
                    </div>
                </div>
            </div>
            <div class="notification-footer">
                <a href="#" class="notification-link">HamÄ±sÄ±nÄ± gÃ¶r</a>
            </div>
        </div>

        <!-- Notification Detail Modal -->
        <div class="notification-modal" id="notificationModal">
            <div class="notification-modal-content">
                <div class="notification-modal-header">
                    <div class="notification-modal-icon">
                        <i class="material-icons">info</i>
                    </div>
                    <h3 class="notification-modal-title">BildiriÅŸ baÅŸlÄ±ÄŸÄ±</h3>
                    <button class="notification-modal-close">
                        <i class="material-icons">close</i>
                    </button>
                </div>
                <div class="notification-modal-body">
                    <p class="notification-modal-text">BildiriÅŸ mÉ™zmunu burada gÃ¶stÉ™rilÉ™cÉ™k...</p>
                    <div class="notification-modal-time">
                        <i class="material-icons">schedule</i>
                        <span>Zaman mÉ™lumatÄ±</span>
                    </div>
                </div>
                <div class="notification-modal-actions">
                    <button class="btn-modal-ok">
                        <i class="material-icons">link</i> KeÃ§id et
                    </button>
                </div>
            </div>
        </div>
    `;
}

// Notification modal functions
function openNotificationModal($notificationItem) {
    console.log('Opening modal for:', $notificationItem); // Debug

    const id = $notificationItem.data('id');
    const title = $notificationItem.data('title');
    const content = $notificationItem.data('content');
    const time = $notificationItem.data('time');
    const type = $notificationItem.data('type') || 'info';

    console.log('Modal data:', {id, title, content, time, type}); // Debug

    const $modal = $('#notificationModal');
    const $modalIcon = $modal.find('.notification-modal-icon i');
    const $modalTitle = $modal.find('.notification-modal-title');
    const $modalText = $modal.find('.notification-modal-text');
    const $modalTime = $modal.find('.notification-modal-time span');

    // Icon vÉ™ rÉ™ng tÉ™yin etmÉ™
    let iconName = 'info';
    let iconColor = '#2196F3';

    switch(type) {
        case 'warning':
            iconName = 'warning';
            iconColor = '#ff9800';
            break;
        case 'success':
            iconName = 'check_circle';
            iconColor = '#4CAF50';
            break;
        case 'error':
            iconName = 'error';
            iconColor = '#f44336';
            break;
        default:
            iconName = 'info';
            iconColor = '#2196F3';
    }

    $modalIcon.text(iconName).css('color', iconColor);
    $modalTitle.text(title);
    $modalText.text(content);
    $modalTime.text(time);

    // Modal aÃ§ma
    $modal.addClass('show');
    $('body').css('overflow', 'hidden');

    // BildiriÅŸi oxunmuÅŸ kimi iÅŸarÉ™lÉ™
    $notificationItem.removeClass('unread');
    updateNotificationCount();

    console.log('Modal opened successfully'); // Debug
}

function closeNotificationModal() {
    $('#notificationModal').removeClass('show');
    $('body').css('overflow', '');
    console.log('Modal closed'); // Debug
}

function updateNotificationCount() {
    const unreadCount = $('.notification-item.unread').length;
    const $badge = $('.notification-badge');
    const $indicator = $('.notification-indicator');

    $badge.text(unreadCount > 0 ? `${unreadCount} yeni` : 'Yeni yoxdur');
    $indicator.toggle(unreadCount > 0);
}

// Form validasiyalarÄ±
function initializeFormValidations() {
    // TÉ™lÉ™b olunan sahÉ™lÉ™r Ã¼Ã§Ã¼n validasiya
    $('.form-control, .form-select').on('blur', function() {
        const $field = $(this);
        const $formGroup = $field.closest('.form-group');
        const hasRequiredStar = $formGroup.find('.required-star').length > 0;

        if (hasRequiredStar && !$field.val()) {
            $field.css('border-color', '#f44336');
        } else {
            $field.css('border-color', '#ddd');
        }
    });

    $('.form-control, .form-select').on('focus', function() {
        $(this).css('border-color', '');
    });

    // Tarix sahÉ™lÉ™ri
    $('.input-with-icon input[placeholder*="gg.aa.iiii"]').each(function() {
        const $input = $(this);
        const $icon = $input.siblings('.input-group-icon');

        $icon.on('click', function() {
            $input.attr('type', 'date').focus();
        });

        $input.on('focus', function() {
            if ($(this).attr('placeholder') && $(this).attr('placeholder').includes('gg.aa.iiii')) {
                $(this).attr('type', 'date');
            }
        });

        $input.on('blur', function() {
            if (!$(this).val()) {
                $(this).attr('type', 'text');
            }
        });
    });

    // Simvol sayÄŸacÄ±
    $('textarea[maxlength]').on('input', function() {
        const $textarea = $(this);
        const maxLength = parseInt($textarea.attr('maxlength'));
        const currentLength = $textarea.val().length;
        const $counter = $textarea.siblings('.character-count');

        if ($counter.length) {
            $counter.text(`${currentLength} / ${maxLength}`);

            if (currentLength > maxLength * 0.9) {
                $counter.css('color', '#f44336');
            } else {
                $counter.css('color', '#999');
            }
        }
    });
}

// CÉ™dvÉ™l xÃ¼susiyyÉ™tlÉ™ri
function initializeTableFeatures() {
    // CÉ™dvÉ™l sÄ±ralama
    $('.data-table th').has('.material-icons').on('click', function() {
        console.log('SÄ±ralama:', $(this).text());
    });

    // SÉ™hifÉ™lÉ™mÉ™
    $('.page-btn').not(':disabled').not(':has(i)').not(':has(option)').on('click', function() {
        $('.page-btn.active').removeClass('active');
        $(this).addClass('active');
    });



    /*
    $(document).on('click', '.tableActionsBtn', function(e) {
    e.stopPropagation();

    // Bu dropdown konteynerini tap
    const $dropdown = $(this).closest('.table-actions-dropdown');
    const $menu = $dropdown.find('.tableActionsMenu');

    // DigÉ™r menyularÄ± baÄŸla
    $('.tableActionsMenu').not($menu).removeClass('show');

    // Bu menyunu toggle et
    $menu.toggleClass('show');
});
    */



    // KÉ™nara tÄ±klandÄ±qda baÄŸla
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.tableActionsBtn, .tableActionsMenu').length) {
            $('.tableActionsMenu').removeClass('show');
        }
    });
}

// Filter modal
function initializeFilterModal() {
    const $filterModal = $('#filterModal');
    const $openFilterBtn = $('#openFilterModal');

    if ($filterModal.length && $openFilterBtn.length) {
        // Modal aÃ§
        $openFilterBtn.on('click', function() {
            $filterModal.addClass('show');
            $('body').css('overflow', 'hidden');
        });

        // Modal baÄŸla
        $('.close-modal').on('click', closeFilterModal);

        // KÉ™nara tÄ±klandÄ±qda baÄŸla
        $filterModal.on('click', function(e) {
            if (e.target === this) {
                closeFilterModal();
            }
        });

        // ESC dÃ¼ymÉ™si ilÉ™ baÄŸla
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $filterModal.hasClass('show')) {
                closeFilterModal();
            }
        });

    }
}

function closeFilterModal() {
    $('#filterModal').removeClass('show');
    $('body').css('overflow', '');
}

function resetFilters() {
    $('#filterModal .filter-input').each(function() {
        const $input = $(this);
        if ($input.is('input[type="text"], input[type="number"], input[type="date"]')) {
            $input.val('');
        } else if ($input.is('select')) {
            $input.prop('selectedIndex', 0);
        }
    });
}

function applyFilters() {
    const filters = {};

    $('#filterModal .filter-input').each(function() {
        const $input = $(this);
        if ($input.val()) {
            const label = $input.closest('.filter-field').find('.filter-label').text();
            filters[label] = $input.val();
        }
    });

    console.log('TÉ™tbiq edilÉ™n filterlÉ™r:', filters);
    closeFilterModal();
}




// TÉ™fÉ™rrÃ¼at sÉ™hifÉ™si xÃ¼susiyyÉ™tlÉ™ri
function initializeDetailPage() {
    // Ä°lk 4 bÃ¶lmÉ™ni aÃ§
    $('.section-header').slice(0, 4).removeClass('collapsed');

    // XÉ™ritÉ™ni baÅŸlat
    if ($('#map').length && typeof L !== 'undefined') {
        const map = L.map('map').setView([38.9637, 48.5147], 14);

        L.tileLayer('https://api.maptiler.com/maps/hybrid/256/{z}/{x}/{y}.jpg?key=BxjgTP79VajMpRLFl1z7', {
            attribution: 'Â© MapTiler Â© OpenStreetMap contributors'
        }).addTo(map);

        L.marker([38.9637, 48.5147]).addTo(map);
    }
}

// BÃ¶lmÉ™ toggle
function toggleSection(header) {
    $(header).toggleClass('collapsed');
}

// Form yadda saxla
function saveForm() {
    let isValid = true;

    $('.form-control, .form-select').each(function() {
        const $field = $(this);
        const $formGroup = $field.closest('.form-group');
        const hasRequiredStar = $formGroup.find('.required-star').length > 0;

        if (hasRequiredStar && !$field.val()) {
            $field.css('border-color', '#f44336');
            isValid = false;
        }
    });

    if (isValid) {
        console.log('Form uÄŸurla saxlanÄ±ldÄ±');
        // Form saxlama mÉ™ntigi burada yazÄ±lacaq
        alert('Form uÄŸurla saxlanÄ±ldÄ±!');
    } else {
        alert('ZÉ™hmÉ™t olmasa bÃ¼tÃ¼n mÉ™cburi sahÉ™lÉ™ri doldurun.');
    }
}

// Geri git
function goBack() {
    window.history.back();
}

// Mobil uyÄŸunluq
function setupMobileResponsiveness() {
    if (window.innerWidth <= 768) {
        $('.sidebar').addClass('mobile-sidebar');

        // Mobil menyu dÃ¼ymÉ™si É™lavÉ™ et
        if (!$('.mobile-menu-toggle').length) {
            $('body').append(`
                <button class="mobile-menu-toggle" style="
                    position: fixed;
                    left: 20px;
                    top: 70px;
                    z-index: 1001;
                    background: white;
                    border: none;
                    padding: 8px;
                    border-radius: 4px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    display: block;
                ">
                    <i class="material-icons">menu</i>
                </button>
            `);

            $('.mobile-menu-toggle').on('click', function() {
                $('.sidebar').toggleClass('active');
            });
        }
    } else {
        $('.mobile-menu-toggle').remove();
        $('.sidebar').removeClass('mobile-sidebar active');
    }
}

// PÉ™ncÉ™rÉ™ Ã¶lÃ§Ã¼sÃ¼ dÉ™yiÅŸdikdÉ™
$(window).on('resize', function() {
    setupMobileResponsiveness();
});

// Global funksiyalar (HTML-dÉ™n Ã§aÄŸÄ±rÄ±la bilÉ™r)
window.toggleSection = toggleSection;
window.saveForm = saveForm;
window.goBack = goBack;
window.resetFilters = resetFilters;
window.applyFilters = applyFilters;
window.closeFilterModal = closeFilterModal;




















// Table column resize functionality
function initializeTableResize() {
    const table = document.querySelector('.resizable-table');
    if (!table) return;

    let isResizing = false;
    let currentHeader = null;
    let startX = 0;
    let startWidth = 0;

    // Resize handle'lar Ã¼zÉ™rindÉ™ mouse down
    table.querySelectorAll('.resize-handle').forEach(handle => {
        handle.addEventListener('mousedown', (e) => {
            isResizing = true;
            currentHeader = handle.parentElement;
            startX = e.pageX;
            startWidth = currentHeader.offsetWidth;

            handle.classList.add('resizing');
            document.body.classList.add('col-resizing');

            e.preventDefault();
        });
    });

    // Mouse move
    document.addEventListener('mousemove', (e) => {
        if (!isResizing) return;

        const diffX = e.pageX - startX;
        const newWidth = Math.max(100, startWidth + diffX); // Minimum 100px

        currentHeader.style.width = newWidth + 'px';
        currentHeader.style.minWidth = newWidth + 'px';
        currentHeader.style.maxWidth = newWidth + 'px';
    });

    // Mouse up
    document.addEventListener('mouseup', () => {
        if (isResizing) {
            isResizing = false;
            currentHeader = null;

            document.querySelectorAll('.resize-handle').forEach(handle => {
                handle.classList.remove('resizing');
            });

            document.body.classList.remove('col-resizing');

            // SÃ¼tun geniÅŸliklÉ™rini localStorage'da saxla (opsional)
            saveColumnWidths();
        }
    });

    // Double click to auto-fit
    table.querySelectorAll('.resize-handle').forEach(handle => {
        handle.addEventListener('dblclick', (e) => {
            e.stopPropagation();
            autoFitColumn(handle.parentElement);
        });
    });
}

// Auto-fit column to content
function autoFitColumn(th) {
    const table = th.closest('table');
    const index = Array.from(th.parentElement.children).indexOf(th);
    let maxWidth = th.scrollWidth;

    // Find max width in column
    table.querySelectorAll('tbody tr').forEach(row => {
        const cell = row.children[index];
        if (cell) {
            const cellWidth = cell.scrollWidth;
            maxWidth = Math.max(maxWidth, cellWidth);
        }
    });

    // Set width with some padding
    const newWidth = maxWidth + 20;
    th.style.width = newWidth + 'px';
    th.style.minWidth = newWidth + 'px';
    th.style.maxWidth = newWidth + 'px';

    saveColumnWidths();
}

// Save column widths to localStorage
function saveColumnWidths() {
    const widths = {};
    document.querySelectorAll('.resizable-table th').forEach((th, index) => {
        if (th.style.width) {
            widths[index] = th.style.width;
        }
    });
    localStorage.setItem('tableColumnWidths', JSON.stringify(widths));
}

// Restore column widths from localStorage
function restoreColumnWidths() {
    const savedWidths = localStorage.getItem('tableColumnWidths');
    if (savedWidths) {
        const widths = JSON.parse(savedWidths);
        document.querySelectorAll('.resizable-table th').forEach((th, index) => {
            if (widths[index]) {
                th.style.width = widths[index];
                th.style.minWidth = widths[index];
                th.style.maxWidth = widths[index];
            }
        });
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    initializeTableResize();
    restoreColumnWidths();
});

// jQuery ready-dÉ™ dÉ™ É™lavÉ™ et
$(document).ready(function() {
    initializeTableResize();
    restoreColumnWidths();
    // Select all checkbox
    $('#selectAllCheckbox').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).is(':checked'));
    });
});



















// Select2 vÉ™ Date Range Picker initialize
function initializeAdvancedFilters() {
    // ÆvvÉ™lcÉ™ modal tam yÃ¼klÉ™nsin
    setTimeout(function() {
        // Select2 destroy et (É™gÉ™r varsa)
        $('.filter-modal select.filter-input').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });

        // Select2 initialize
        $('.filter-modal select.filter-input').select2({
            placeholder: "SeÃ§in",
            allowClear: false,
            width: '100%',
            minimumResultsForSearch: 10,
            dropdownParent: $('#filterModal'),
            language: {
                noResults: function() {
                    return "NÉ™ticÉ™ tapÄ±lmadÄ±";
                },
                searching: function() {
                    return "AxtarÄ±lÄ±r...";
                }
            }
        });
    }, 200);

    // Date range picker initialize
    $('.daterange-input').daterangepicker({
        autoUpdateInput: false,
        locale: {
            format: 'DD.MM.YYYY',
            separator: ' - ',
            applyLabel: 'TÉ™tbiq et',
            cancelLabel: 'LÉ™ÄŸv et',
            fromLabel: 'BaÅŸlanÄŸÄ±c',
            toLabel: 'BitiÅŸ',
            customRangeLabel: 'XÃ¼susi',
            weekLabel: 'H',
            daysOfWeek: ['B', 'Be', 'Ã‡', 'Ca', 'C', 'Å', 'B'],
            monthNames: ['Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'Ä°yun',
                'Ä°yul', 'Avqust', 'Sentyabr', 'Oktyabr', 'Noyabr', 'Dekabr'],
            firstDay: 1
        },
        ranges: {
            'Bu gÃ¼n': [moment(), moment()],
            'DÃ¼nÉ™n': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Son 7 gÃ¼n': [moment().subtract(6, 'days'), moment()],
            'Son 30 gÃ¼n': [moment().subtract(29, 'days'), moment()],
            'Bu ay': [moment().startOf('month'), moment().endOf('month')],
            'KeÃ§É™n ay': [moment().subtract(1, 'month').startOf('month'),
                moment().subtract(1, 'month').endOf('month')],
            'Bu il': [moment().startOf('year'), moment()]
        },
        showDropdowns: true,
        opens: 'left'
    });

    // Date range seÃ§ildikdÉ™
    $('.daterange-input').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD.MM.YYYY') + ' - ' + picker.endDate.format('DD.MM.YYYY'));
    });

    // Date range lÉ™ÄŸv edildikdÉ™
    $('.daterange-input').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
}

// Modal aÃ§Ä±ldÄ±qda initialize et
$('#openFilterModal').on('click', function() {
    $('#filterModal').addClass('show');
    $('body').css('overflow', 'hidden');
});
initializeAdvancedFilters();
// Reset funksiyasÄ±nÄ± update et
function resetFilters() {
    $('#filterModal .filter-input').each(function() {
        const $input = $(this);
        if ($input.hasClass('daterange-input')) {
            $input.val('');
            $input.data('daterangepicker').setStartDate(moment());
            $input.data('daterangepicker').setEndDate(moment());
        } else if ($input.is('select')) {
            $input.val(null).trigger('change');
        } else {
            $input.val('');
        }
    });
}



function cancelForm() {
    if (confirm('DÉ™yiÅŸikliklÉ™ri lÉ™ÄŸv etmÉ™k istÉ™diyinizdÉ™n É™minsiniz?')) {
        window.history.back();
    }
    return false;
}
function toggleCatalogMenu(event, id) {
    event.stopPropagation();
    document.querySelectorAll('.catalog-dropdown-menu').forEach(menu => {
        if (menu.id !== `catalogMenu-${id}`) {
            menu.classList.remove('show');
        }
    });
    const menu = document.getElementById(`catalogMenu-${id}`);
    if (menu) {
        menu.classList.toggle('show');
    }
}
function toggleDetailActionsMenu(event) {
    event.stopPropagation();
    const menu = document.getElementById('detailActionsMenu');
    menu.classList.toggle('show');
}

// Click event for detail actions button
document.getElementById('detailActionsBtn')?.addEventListener('click', toggleDetailActionsMenu);

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.detail-actions-dropdown')) {
        document.querySelectorAll('.detail-actions-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});
