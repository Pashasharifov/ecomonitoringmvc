<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Actions | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .material-icons.sort-icon{
            font-size: 12px;
        }
        .nested-submenu-section {
            margin-left: 0;
            border-left: 2px solid #e0e0e0;
        }
        .nested-submenu-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            padding-left: 30px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: #666;
            transition: all 0.2s ease;
            margin: 0;
        }
        .nested-submenu-title:hover {
            background-color: #f5f5f5;
            color: #333;
        }
        .nested-submenu-title i.material-icons:first-child {
            font-size: 18px;
            margin-right: 8px;
            transition: transform 0.2s ease;
        }
        .nested-items {
            background-color: #fafafa;
        }
        .nested-items .submenu-item {
            padding-left: 50px;
            font-size: 13px;
            color: #777;
        }
        .nested-items .submenu-item:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        .nested-submenu-title.open i.material-icons:first-child {
            transform: rotate(90deg);
        }

        /* Pagination Container */
        #paginationContainer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #e0e0e0;
            flex-wrap: wrap;
            gap: 12px;
        }
        /* Info text */
        #paginationContainer .pagination-info {
            font-size: 13px;
            color: #555;
            font-weight: 500;
        }
        /* Links wrapper */
        #paginationContainer .pagination-links nav {
            display: flex;
            gap: 6px;
        }
        /* Buttons */
        #paginationContainer nav a,
        #paginationContainer nav span {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #555;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
            line-height: 1;
        }
        /* Hover */
        #paginationContainer nav a:hover {
            background: #f0f7ff;
            border-color: #2196f3;
            color: #2196f3;
        }
        /* Active page */
        #paginationContainer nav span[aria-current="page"] {
            background: #2196f3;
            border-color: #2196f3;
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(33, 150, 243, 0.2);
        }
        /* Disabled */
        #paginationContainer nav span[aria-disabled="true"] {
            opacity: 0.4;
            cursor: not-allowed;
            background: #f5f5f5;
            pointer-events: none;
        }
        /* Prev / Next */
        #paginationContainer nav a[rel="prev"],
        #paginationContainer nav a[rel="next"] {
            font-weight: 600;
            padding: 0 14px;
        }
        /* Dots (...) */
        #paginationContainer nav span:not([aria-current]):not([aria-disabled]) {
            border-color: transparent;
            background: transparent;
            cursor: default;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content" id="mainContent">
    <div class="table-section">
        <div class="table-header">
            <h2 class="table-title">Hərəkətlər (Actions)</h2>
            <div class="table-actions">
                <a href="{{ route('actions.create') }}" class="btn-action btn-primary">
                    <i class="material-icons">add</i>
                    Əlavə et
                </a>
            </div>
        </div>

        <div class="table-filters">
            <div class="filter-inputs-group">
                <div class="filter-search">
                    <i class="material-icons">search</i>
                    <input type="text" id="searchInput" placeholder="Axtar..." class="search-input">
                </div>

                <button class="filter-btn" id="refreshBtn">
                    <i class="material-icons">refresh</i>
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <div class="table-loading-container" style="position: relative;">
                <table class="data-table resizable-table">
                    <thead>
                    <tr>
                        <th style="width: 100px; min-width: 100px; max-width: 100px;">
                            <input type="checkbox" id="selectAllCheckbox" class="bulk-checkbox">
                        </th>
                        <th class="sortable resizable" data-sort="id">
                            İD
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="car_id">
                            Avtomobil
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="start_datetime">
                            Başlama tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="end_datetime">
                            Bitmə tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="status">
                            Status
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th style="min-width: 140px;text-align:right">Əməliyyatlar</th>
                    </tr>
                    </thead>
                    <tbody id="actionsTableBody">
                    @foreach($actions as $action)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $action->id }}">
                            </td>
                            <td class="text-nowrap">{{ $action->id }}</td>
                            <td class="text-nowrap">{{ $action->car->dqn ?? 'N/A' }}</td>
                            <td class="text-nowrap">{{ $action->start_datetime->format('d.m.Y H:i') }}</td>
                            <td class="text-nowrap">
                                @if($action->end_datetime)
                                    {{ $action->end_datetime->format('d.m.Y H:i') }}
                                @else
                                    <span class="text-muted">Davam edir</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                            <span class="status-badge {{ $action->end_datetime ? 'status-inactive' : 'status-active' }}">
                                {{ $action->end_datetime ? 'Başa çatıb' : 'Davam edir' }}
                            </span>
                            </td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleActionMenu(event, {{ $action->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="actionMenu-{{ $action->id }}">
                                        <a href="{{ route('actions.show', $action->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('actions.edit', $action->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        @if(!$action->end_datetime)
                                            <a href="javascript:void(0)" onclick="endAction({{ $action->id }})" class="table-action-item">
                                                <i class="material-icons">check_circle</i>
                                                Başa çatdır
                                            </a>
                                        @endif
                                        <form action="{{ route('actions.destroy', $action->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action-item text-danger"
                                                    style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;"
                                                    onclick="return confirm('Silmək istədiyinizə əminsiniz?')">
                                                <i class="material-icons">delete</i>
                                                Sil
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="table-loading-overlay" id="tableLoadingOverlay" style="display: none;">
                    <div style="text-align: center;">
                        <div class="table-loading-spinner"></div>
                        <div class="table-loading-text">Yüklənir...</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="paginationContainer">
            <div class="pagination-info">
                Göstərilir:
                {{ $actions->firstItem() }}–{{ $actions->lastItem() }}
                / {{ $actions->total() }}
            </div>
            <div class="pagination-links">
                {{ $actions->links() }}
            </div>
        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    // Toggle action menu
    function toggleActionMenu(event, actionId) {
        event.stopPropagation();
        const menu = document.getElementById(`actionMenu-${actionId}`);

        // Close all other menus
        document.querySelectorAll('.table-actions-menu').forEach(m => {
            if (m !== menu) m.style.display = 'none';
        });

        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Close menus when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.table-actions-menu').forEach(menu => {
            menu.style.display = 'none';
        });
    });

    // End action function
    function endAction(actionId) {
        Swal.fire({
            title: 'Hərəkəti başa çatdırmaq istəyirsiniz?',
            text: "Cari lokasiya son nöqtə kimi qeyd olunacaq",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Bəli, başa çatdır',
            cancelButtonText: 'Ləğv et'
        }).then((result) => {
            if (result.isConfirmed) {
                // Get current location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        $.ajax({
                            url: `/actions/${actionId}/end`,
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                end_latitude: position.coords.latitude,
                                end_longitude: position.coords.longitude
                            },
                            success: function(response) {
                                Swal.fire('Uğurlu!', 'Hərəkət başa çatdırıldı', 'success')
                                    .then(() => location.reload());
                            },
                            error: function() {
                                Swal.fire('Xəta!', 'Xəta baş verdi', 'error');
                            }
                        });
                    }, function() {
                        Swal.fire('Xəta!', 'Lokasiya məlumatı alına bilmədi', 'error');
                    });
                } else {
                    Swal.fire('Xəta!', 'Brauzer geolokasiya dəstəkləmir', 'error');
                }
            }
        });
    }

    $(document).ready(function() {
        let searchTimeout;

        // Search input
        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue);
            }, 500);
        });

        // Filter function
        function filterTable(search) {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('actions.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#actionsTableBody').html($(response).find('#actionsTableBody').html());
                    $('#paginationContainer').html($(response).find('#paginationContainer').html());
                    $('#tableLoadingOverlay').hide();
                },
                error: function(xhr, status, error) {
                    $('#tableLoadingOverlay').hide();
                    console.error('Xəta:', error);
                }
            });
        }

        // Refresh button
        $('#refreshBtn').on('click', function() {
            $('#searchInput').val('');
            filterTable('');
        });

        // Success message
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Uğurlu!',
            text: '{{ session('success') }}',
            timer: 3000
        });
        @endif
    });
</script>

</body>
</html>
