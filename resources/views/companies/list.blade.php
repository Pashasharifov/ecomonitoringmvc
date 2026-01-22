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

    <title>Şirkətlər | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .material-icons.sort-icon {
            font-size: 12px;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        .status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }
        .alert {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4caf50;
        }
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #f44336;
        }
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
        /* Container */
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
            <h2 class="table-title">Şirkətlər</h2>
            <div class="table-actions">
                <a href="{{ route('companies.create') }}" class="btn-action btn-primary">
                    <i class="material-icons">add</i>
                    Əlavə et
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="material-icons">check_circle</i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="material-icons">error</i>
                {{ session('error') }}
            </div>
        @endif

        <div class="table-filters">
            <div class="filter-inputs-group">
                <div class="filter-search">
                    <i class="material-icons">search</i>
                    <input type="text" placeholder="VÖEN və ya şirkət adı ilə axtar..." class="search-input" id="searchInput">
                </div>

                <select class="filter-select" id="statusFilter" style="min-width: 150px;">
                    <option value="">Bütün statuslar</option>
                    <option value="1">Aktiv</option>
                    <option value="0">Deaktiv</option>
                </select>

                <button class="filter-btn" id="refreshBtn" title="Yenilə">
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
                        <th class="sortable resizable" data-sort="voen">
                            VÖEN
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="legal_name">
                            Hüquqi Ad
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="status">
                            Status
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="created_at">
                            Yaradılma Tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th style="min-width: 140px; text-align:right">Əməliyyatlar</th>
                    </tr>
                    </thead>
                    <tbody id="companiesTableBody">
                    @forelse($companies as $company)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $company->id }}">
                            </td>
                            <td class="text-nowrap">{{ $company->id }}</td>
                            <td class="text-nowrap">{{ $company->voen }}</td>
                            <td class="text-nowrap">{{ $company->legal_name }}</td>
                            <td class="text-nowrap">
                                <span class="status-badge {{ $company->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $company->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $company->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $company->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $company->id }}">
                                        <a href="{{ route('companies.info', $company->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('companies.edit', $company->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('companies.destroy', $company->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action-item text-danger"
                                                    style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;"
                                                    onclick="return confirm('{{ $company->legal_name }} şirkətini silmək istədiyinizə əminsiniz?')">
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
                            <td colspan="7" style="text-align: center; padding: 40px;">
                                <i class="material-icons" style="font-size: 48px; color: #ccc;">business</i>
                                <p style="color: #999; margin-top: 10px;">Heç bir şirkət tapılmadı</p>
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
                {{ $companies->firstItem() }}–{{ $companies->lastItem() }}
                / {{ $companies->total() }}
            </div>

            <div class="pagination-links">
                {{ $companies->links() }}
            </div>

        </div>

    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        let searchTimeout;

        // Axtarış inputu
        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();
            const status = $('#statusFilter').val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue, status);
            }, 500);
        });

        // Status filter
        $('#statusFilter').on('change', function() {
            const searchValue = $('#searchInput').val();
            const status = $(this).val();
            filterTable(searchValue, status);
        });

        // Filter function
        function filterTable(search, status) {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('companies.index') }}",
                type: 'GET',
                data: {
                    search: search,
                    status: status
                },
                success: function(response) {
                    $('#companiesTableBody').html($(response).find('#companiesTableBody').html());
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

        // Refresh button
        $('#refreshBtn').on('click', function() {
            $('#searchInput').val('');
            $('#statusFilter').val('');
            filterTable('', '');
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
</body>
</html>
