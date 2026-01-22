<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Çatdırılmalar | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-collected {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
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
            <h2 class="table-title">Çatdırılmalar</h2>
            <div class="table-actions">
                <a href="{{ route('deliveries.create') }}" class="btn-action btn-primary">
                    <i class="material-icons">add</i>
                    Əlavə et
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="padding: 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="padding: 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-filters">
            <div class="filter-inputs-group">
                <div class="filter-search">
                    <i class="material-icons">search</i>
                    <input type="text" id="searchInput" placeholder="Axtar..." class="search-input">
                </div>

                <select id="statusFilter" class="filter-select" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; margin-left: 10px;">
                    <option value="">Bütün statuslar</option>
                    <option value="pending">Gözləmədə</option>
                    <option value="collected">Toplanıb</option>
                    <option value="delivered">Çatdırılıb</option>
                </select>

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
                        <th class="sortable resizable" data-sort="order">
                            Sifariş
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="utilizer">
                            Utilizator
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="waste_types">
                            Tullantı növləri
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="status">
                            Status
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="special_case">
                            Xüsusi hal
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="collected_at">
                            Toplanma tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="delivered_at">
                            Çatdırılma tarixi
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
                    <tbody id="catalogsTableBody">
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $delivery->id }}">
                            </td>
                            <td class="text-nowrap">{{ $delivery->id }}</td>
                            <td class="text-nowrap">
                                @if($delivery->order)
                                    <a href="{{ route('orders.show', $delivery->order_id) }}" style="color: #007bff; text-decoration: none;">
                                        #{{ $delivery->order_id }}
                                    </a>
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $delivery->utilizer->name ?? '-' }}</td>
                            <td class="text-nowrap">
                                @if($delivery->wasteTypes->count() > 0)
                                    @foreach($delivery->wasteTypes as $wasteType)
                                        <div style="margin-bottom: 4px;">
                                            {{ $wasteType->name }}:
                                            <strong>{{ $wasteType->pivot->quantity }} {{ $wasteType->pivot->unit }}</strong>
                                        </div>
                                    @endforeach
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @php
                                    $statusClass = match($delivery->status) {
                                        'pending' => 'status-pending',
                                        'collected' => 'status-collected',
                                        'delivered' => 'status-delivered',
                                        default => 'status-pending'
                                    };
                                    $statusText = match($delivery->status) {
                                        'pending' => 'Gözləmədə',
                                        'collected' => 'Toplanıb',
                                        'delivered' => 'Çatdırılıb',
                                        default => 'Gözləmədə'
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <span class="status-badge {{ $delivery->special_case ? 'status-active' : 'status-inactive' }}">
                                    {{ $delivery->special_case ? 'Bəli' : 'Xeyr' }}
                                </span>
                                @if($delivery->special_case && $delivery->special_case_type)
                                    <div style="font-size: 11px; color: #666; margin-top: 4px;">
                                        {{ $delivery->special_case_type }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                {{ $delivery->collected_at ? $delivery->collected_at->format('d.m.Y H:i') : '-' }}
                            </td>
                            <td class="text-nowrap">
                                {{ $delivery->delivered_at ? $delivery->delivered_at->format('d.m.Y H:i') : '-' }}
                            </td>
                            <td class="text-nowrap">{{ $delivery->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $delivery->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $delivery->id }}">
                                        <a href="{{ route('deliveries.show', $delivery->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('deliveries.edit', $delivery->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        @if($delivery->status === 'pending')
                                            <button type="button" class="table-action-item" onclick="updateStatus({{ $delivery->id }}, 'collected')" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
                                                <i class="material-icons">check_circle</i>
                                                Toplandı
                                            </button>
                                        @endif
                                        @if($delivery->status === 'collected')
                                            <button type="button" class="table-action-item" onclick="updateStatus({{ $delivery->id }}, 'delivered')" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
                                                <i class="material-icons">local_shipping</i>
                                                Çatdırıldı
                                            </button>
                                        @endif
                                        <form action="{{ route('deliveries.destroy', $delivery->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action-item text-danger" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;" onclick="return confirm('Silmək istədiyinizə əminsiniz?')">
                                                <i class="material-icons">delete</i>
                                                Sil
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align: center; padding: 40px; color: #999;">
                                <i class="material-icons" style="font-size: 48px; display: block; margin-bottom: 10px;">inbox</i>
                                Heç bir çatdırılma tapılmadı
                            </td>
                        </tr>
                    @endforelse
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
                {{ $deliveries->firstItem() }}–{{ $deliveries->lastItem() }}
                / {{ $deliveries->total() }}
            </div>
            <div class="pagination-links">
                {{ $deliveries->links() }}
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

        $('#searchInput, #statusFilter').on('keyup change', function() {
            clearTimeout(searchTimeout);
            const searchValue = $('#searchInput').val();
            const statusValue = $('#statusFilter').val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue, statusValue);
            }, 500);
        });

        function filterTable(search, status) {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('deliveries.index') }}",
                type: 'GET',
                data: {
                    search: search,
                    status: status
                },
                success: function(response) {
                    $('#catalogsTableBody').html($(response).find('#catalogsTableBody').html());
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
            $('#statusFilter').val('');
            filterTable('', '');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });

    function updateStatus(deliveryId, newStatus) {
        if (!confirm('Statusu dəyişmək istədiyinizə əminsiniz?')) {
            return;
        }

        $.ajax({
            url: `/deliveries/${deliveryId}/status`,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status: newStatus
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Uğurlu!',
                    text: 'Status uğurla yeniləndi!',
                    timer: 2000,
                    showConfirmButton: false
                });
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Xəta!',
                    text: 'Status yenilənərkən xəta baş verdi!'
                });
            }
        });
    }

    document.addEventListener('click', function() {
        document.querySelectorAll('.catalog-dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
    });
</script>

</body>
</html>
