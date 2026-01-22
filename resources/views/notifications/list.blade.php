<!DOCTYPE html>
<html lang="az">
<head>
    <style>
        body {
            transition: opacity ease-in 0.2s;
        }
        body[unresolved] {
            opacity: 0;
            display: block;
            overflow: hidden;
            position: relative;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Bildirişlər | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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
            <h2 class="table-title">Bildirişlər</h2>
        </div>

        <div class="table-filters">
            <div class="filter-inputs-group">
                <div class="filter-search">
                    <i class="material-icons">search</i>
                    <input type="text" placeholder="Axtar..." class="search-input">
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
                        <th class="sortable resizable" data-sort="id">
                            İD
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="type">
                            Növ
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="description">
                            Açıqlama
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="created_at">
                            Yaradılma tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                    </tr>
                    </thead>
                    <tbody id="notificationsTableBody">
                    @foreach($notifications as $notification)
                        <tr>
                            <td class="text-nowrap">{{ $notification->id }}</td>
                            <td class="text-nowrap">{{ $notification->type ?? '-' }}</td>
                            <td>{{ $notification->description }}</td>
                            <td class="text-nowrap">{{ $notification->created_at->format('d.m.Y H:i') }}</td>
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
                {{ $notifications->firstItem() }}–{{ $notifications->lastItem() }}
                / {{ $notifications->total() }}
            </div>
            <div class="pagination-links">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let searchTimeout;

        $('.search-input').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue);
            }, 500);
        });

        function filterTable(search) {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('notifications.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#notificationsTableBody').html($(response).find('#notificationsTableBody').html());
                    $('#paginationContainer').html($(response).find('#paginationContainer').html());
                    $('#tableLoadingOverlay').hide();
                },
                error: function() {
                    $('#tableLoadingOverlay').hide();
                    Swal.fire({
                        icon: 'error',
                        title: 'Xəta',
                        text: 'Axtarış zamanı xəta baş verdi'
                    });
                }
            });
        }

        $('#refreshBtn').on('click', function() {
            $('.search-input').val('');
            filterTable('');
        });
    });
</script>

</body>
</html>
