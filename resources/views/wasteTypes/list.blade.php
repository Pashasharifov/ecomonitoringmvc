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

    <title>Tullantı Tipləri | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .material-icons.sort-icon{
            font-size: 12px;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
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
    <div class="table-section">
        <div class="table-header">
            <h2 class="table-title">Tullantı Tipləri</h2>
            <div class="table-actions">
                <a href="{{ route('waste-types.create') }}" class="btn-action btn-primary">
                    <i class="material-icons">add</i>
                    Əlavə et
                </a>
            </div>
        </div>

        <div class="table-filters">
            <div class="filter-inputs-group">
                <div class="filter-search">
                    <i class="material-icons">search</i>
                    <input type="text" placeholder="Axtar..." class="search-input">
                </div>

                <button class="filter-btn" id="openFilterModal">
                    <i class="material-icons">filter_alt</i>
                </button>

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
                        <th class="sortable resizable" data-sort="name">
                            Tullantı tipi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="status">
                            Status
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
                    <tbody id="wasteTypesTableBody">
                    @foreach($wasteTypes as $wasteType)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $wasteType->id }}">
                            </td>
                            <td class="text-nowrap">{{ $wasteType->id }}</td>
                            <td class="text-nowrap">{{ $wasteType->name }}</td>
                            <td class="text-nowrap">
                            <span class="status-badge {{ $wasteType->status ? 'status-active' : 'status-inactive' }}">
                                {{ $wasteType->status ? 'Aktiv' : 'Deaktiv' }}
                            </span>
                            </td>
                            <td class="text-nowrap">{{ $wasteType->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $wasteType->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $wasteType->id }}">
                                        <a href="{{ route('waste-types.info', $wasteType->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('waste-types.edit', $wasteType->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('waste-types.toggle-status', $wasteType->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="table-action-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
                                                <i class="material-icons">{{ $wasteType->status ? 'toggle_off' : 'toggle_on' }}</i>
                                                {{ $wasteType->status ? 'Deaktiv et' : 'Aktiv et' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('waste-types.destroy', $wasteType->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action-item text-danger" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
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
                {{ $wasteTypes->firstItem() }}–{{ $wasteTypes->lastItem() }}
                / {{ $wasteTypes->total() }}
            </div>

            <div class="pagination-links">
                {{ $wasteTypes->links() }}
            </div>
        </div>
    </div>
</main>

<!-- Filter Modal -->
<div class="filter-modal" id="filterModal">
    <div class="filter-modal-content">
        <div class="filter-modal-header">
            <h3 class="filter-modal-title">FİLTERLƏR</h3>
            <button class="close-modal" onclick="closeFilterModal()">
                <i class="material-icons">close</i>
            </button>
        </div>

        <div class="filter-modal-body">
            <div class="filter-group">
                <div class="filter-input-group">
                    <div class="filter-field">
                        <label class="filter-label">Status</label>
                        <select class="filter-input" id="filterStatus">
                            <option value="">Hamısı</option>
                            <option value="1">Aktiv</option>
                            <option value="0">Deaktiv</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-modal-footer">
            <div class="filter-result-count" id="filterResultCount"></div>
            <div class="filter-modal-actions">
                <button class="btn-reset" onclick="resetFilters()">
                    Sıfırla
                </button>
                <button class="btn-apply" onclick="applyFilters()">
                    Tətbiq et
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        let searchTimeout;

        // Axtarış inputu
        $('.search-input').on('keyup', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();

            searchTimeout = setTimeout(function() {
                filterTable(searchValue);
            }, 500);
        });

        function filterTable(search, status = '') {
            $('#tableLoadingOverlay').show();

            $.ajax({
                url: "{{ route('waste-types.index') }}",
                type: 'GET',
                data: {
                    search: search,
                    status: status
                },
                success: function(response) {
                    $('#wasteTypesTableBody').html($(response).find('#wasteTypesTableBody').html());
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

        // Refresh düyməsi
        $('#refreshBtn').on('click', function() {
            $('.search-input').val('');
            $('#filterStatus').val('');
            filterTable('');
        });

        // Filter modal
        window.openFilterModal = function() {
            $('#filterModal').addClass('show');
        }

        window.closeFilterModal = function() {
            $('#filterModal').removeClass('show');
        }

        window.applyFilters = function() {
            const search = $('.search-input').val();
            const status = $('#filterStatus').val();
            filterTable(search, status);
            closeFilterModal();
        }

        window.resetFilters = function() {
            $('#filterStatus').val('');
            $('.search-input').val('');
            filterTable('');
            closeFilterModal();
        }

        // Success/Error mesajları
{{--        @if(session('success'))--}}
{{--        Swal.fire({--}}
{{--            icon: 'success',--}}
{{--            title: 'Uğurlu!',--}}
{{--            text: '{{ session('success') }}',--}}
{{--            timer: 3000--}}
{{--        });--}}
{{--        @endif--}}

{{--        @if(session('error'))--}}
{{--        Swal.fire({--}}
{{--            icon: 'error',--}}
{{--            title: 'Xəta!',--}}
{{--            text: '{{ session('error') }}'--}}
{{--        });--}}
{{--        @endif--}}
    });
</script>

</body>
</html>
