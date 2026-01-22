<!DOCTYPE html>
<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Toplama əmrləri | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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

        .special-case-info {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .special-case-tooltip {
            position: relative;
            cursor: help;
        }

        .special-case-tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 8px 12px;
            background: #333;
            color: white;
            border-radius: 4px;
            white-space: nowrap;
            font-size: 12px;
            z-index: 1000;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content" id="mainContent">
    <div class="table-section">
        <div class="table-header">
            <h2 class="table-title">Toplama əmrləri</h2>
            <div class="table-actions">
                <a href="{{ route('orders.create') }}" class="btn-action btn-primary">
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
                        <th class="sortable resizable" data-sort="organization">
                            Təşkilat
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="utilizer">
                            Utilizator
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="car">
                            Maşın
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="waste_types">
                            Tullantı növləri
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="special_case">
                            Xüsusi hal
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="created_at">
                            Yaradılma tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th style="min-width: 140px;text-align:right">Əməliyyatlar</th>
                    </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $order->id }}">
                            </td>
                            <td class="text-nowrap">{{ $order->id }}</td>
                            <td class="text-nowrap">{{ $order->organization->name ?? 'N/A' }}</td>
                            <td class="text-nowrap">{{ $order->utilizer->name ?? 'N/A' }}</td>
                            <td class="text-nowrap">
                                @if($order->car)
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <span style="font-weight: 500;">{{ $order->car->dqn }}</span>
                                        <span style="color: #666; font-size: 12px;">{{ $order->car->user->first_name . ' ' . $order->car->user->last_name }}</span>
                                    </div>
                                @else
                                    <span style="color: #999;">Təyin edilməyib</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($order->wasteTypes->count() > 0)
                                    <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;"
                                         title="{{ $order->wasteTypes->pluck('name')->implode(', ') }}">
                                        {{ $order->wasteTypes->pluck('name')->implode(', ') }}
                                    </div>
                                @else
                                    <span style="color: #999;">Yoxdur</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($order->special_case)
                                    <div class="special-case-info">
                                        <span class="status-badge status-active">Bəli</span>
                                        @if($order->special_case_type || $order->special_case_note || $order->special_case_date)
                                            <i class="material-icons special-case-tooltip"
                                               style="font-size: 16px; color: #ffc107;"
                                               data-tooltip="
                                                   @if($order->special_case_type)Növ: {{ $order->special_case_type }}&#10;@endif
                                                   @if($order->special_case_date)Tarix: {{ \Carbon\Carbon::parse($order->special_case_date)->format('d.m.Y H:i') }}&#10;@endif
                                                   @if($order->special_case_note)Qeyd: {{ $order->special_case_note }}@endif
                                               ">
                                                info
                                            </i>
                                        @endif
                                    </div>
                                @else
                                    <span class="status-badge status-inactive">Xeyr</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $order->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $order->id }}">
                                        <a href="{{ route('orders.show', $order->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('orders.edit', $order->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline;">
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
                {{ $orders->firstItem() }}–{{ $orders->lastItem() }}
                / {{ $orders->total() }}
            </div>

            <div class="pagination-links">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script>
    $(document).ready(function() {
        let searchTimeout;

        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue);
            }, 500);
        });

        function filterTable(search) {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('orders.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#ordersTableBody').html($(response).find('#ordersTableBody').html());
                    $('#paginationContainer').html($(response).find('#paginationContainer').html());
                    $('#tableLoadingOverlay').hide();
                },
                error: function(xhr, status, error) {
                    $('#tableLoadingOverlay').hide();
                    console.error('Xəta:', error);
                }
            });
        }

        $('#refreshBtn').on('click', function() {
            $('#searchInput').val('');
            filterTable('');
        });

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Uğurlu!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Xəta!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false
        });
        @endif
    });

    function toggleCatalogMenu(event, id) {
        event.stopPropagation();
        const menu = document.getElementById('catalogMenu-' + id);
        const allMenus = document.querySelectorAll('.catalog-dropdown-menu');

        allMenus.forEach(m => {
            if (m !== menu) {
                m.classList.remove('show');
            }
        });

        menu.classList.toggle('show');
    }

    document.addEventListener('click', function() {
        const allMenus = document.querySelectorAll('.catalog-dropdown-menu');
        allMenus.forEach(menu => {
            menu.classList.remove('show');
        });
    });
</script>

</body>
</html>
