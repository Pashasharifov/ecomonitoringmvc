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

    <title>İstifadəçilər | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content" id="mainContent">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success" style="margin: 20px; padding: 15px; background: #d4edda; color: #155724; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="margin: 20px; padding: 15px; background: #f8d7da; color: #721c24; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Table Section -->
    <div class="table-section">
        <div class="table-header">
            <h2 class="table-title">Utilizatorlar</h2>
            <div class="table-actions">
                <a href="{{ route('utilizers.create') }}" class="btn-action btn-primary">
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

        <!-- Table wrapper -->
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
                        <th class="sortable resizable" data-sort="name">
                            Ad
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="address">
                            Ünvan
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="contact_full_name">
                            Əlaqə şəxsi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="contact_phone">
                            Telefon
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
                    <tbody id="utilizersTableBody">
                    @forelse($utilizers as $utilizer)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $utilizer->id }}">
                            </td>
                            <td class="text-nowrap">{{ $utilizer->id }}</td>
                            <td class="text-nowrap">{{ $utilizer->name }}</td>
                            <td class="text-nowrap" title="{{ $utilizer->address }}">
                                {{ Str::limit($utilizer->address, 50) }}
                            </td>
                            <td class="text-nowrap">{{ $utilizer->contact_full_name }}</td>
                            <td class="text-nowrap">{{ $utilizer->contact_phone ?? '-' }}</td>
                            <td class="text-nowrap">
                                <span class="status-badge {{ $utilizer->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $utilizer->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $utilizer->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $utilizer->id }}">
                                        <a href="{{ route('utilizers.show', $utilizer->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('utilizers.edit', $utilizer->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('utilizers.toggle-status', $utilizer->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="table-action-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
                                                <i class="material-icons">{{ $utilizer->status ? 'toggle_off' : 'toggle_on' }}</i>
                                                {{ $utilizer->status ? 'Deaktiv et' : 'Aktiv et' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('utilizers.destroy', $utilizer->id) }}" method="POST" style="display: inline;">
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
                            <td colspan="8" style="text-align: center; padding: 30px;">
                                <i class="material-icons" style="font-size: 48px; color: #ccc;">inbox</i>
                                <p style="color: #999; margin-top: 10px;">Məlumat tapılmadı</p>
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
                {{ $utilizers->firstItem() }}–{{ $utilizers->lastItem() }}
                / {{ $utilizers->total() }}
            </div>

            <div class="pagination-links">
                {{ $utilizers->links() }}
            </div>
        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    $(document).ready(function() {
        let searchTimeout;

        // Axtarış inputu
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
                url: "{{ route('utilizers.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#utilizersTableBody').html($(response).find('#utilizersTableBody').html());
                    $('#paginationContainer').html($(response).find('#paginationContainer').html());
                    $('#tableLoadingOverlay').hide();
                },
                error: function(xhr, status, error) {
                    $('#tableLoadingOverlay').hide();
                    console.error('Xəta:', error);

                    Swal.fire({
                        icon: 'error',
                        title: 'Xəta',
                        text: 'Məlumatlar yüklənərkən xəta baş verdi',
                    });
                }
            });
        }

        // Refresh button
        $('#refreshBtn').on('click', function() {
            $('#searchInput').val('');
            filterTable('');
        });

        // Success/Error mesajlarını avtomatik gizlətmək
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    });

    // Dropdown menu toggle function
    function toggleCatalogMenu(event, id) {
        event.stopPropagation();

        // Bütün açıq menuları bağla
        $('.catalog-dropdown-menu').not('#catalogMenu-' + id).removeClass('show');

        // Cari menunu toggle et
        $('#catalogMenu-' + id).toggleClass('show');
    }

    // Kənara klik edəndə menuları bağla
    $(document).on('click', function(event) {
        if (!$(event.target).closest('.table-actions-dropdown').length) {
            $('.catalog-dropdown-menu').removeClass('show');
        }
    });

    // Select all checkbox
    $('#selectAllCheckbox').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).prop('checked'));
    });

    // Individual checkbox
    $('.item-checkbox').on('change', function() {
        const allChecked = $('.item-checkbox:checked').length === $('.item-checkbox').length;
        $('#selectAllCheckbox').prop('checked', allChecked);
    });
</script>

</body>
</html>
