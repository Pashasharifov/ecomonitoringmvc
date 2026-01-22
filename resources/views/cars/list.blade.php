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

    <title>Avtomobillər | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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
            <h2 class="table-title">Avtomobillər</h2>
            <div class="table-actions">
                <a href="{{ route('cars.create') }}" class="btn-action btn-primary">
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
                        <th class="sortable resizable" data-sort="dqn">
                            DQN
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="marka">
                            Marka
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="model">
                            Model
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="year">
                            İl
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="user">
                            İstifadəçi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="company">
                            Şirkət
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
                    <tbody id="carsTableBody">
                    @foreach($cars as $car)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $car->id }}">
                            </td>
                            <td class="text-nowrap">{{ $car->id }}</td>
                            <td class="text-nowrap">{{ $car->dqn ?? '-' }}</td>
                            <td class="text-nowrap">{{ $car->marka ?? '-' }}</td>
                            <td class="text-nowrap">{{ $car->model ?? '-' }}</td>
                            <td class="text-nowrap">{{ $car->year ?? '-' }}</td>
                            <td class="text-nowrap">{{ $car->user->first_name ?? '-' }} {{ $car->user->last_name ?? '' }}</td>
                            <td class="text-nowrap">{{ $car->company->legal_name ?? '-' }}</td>
                            <td class="text-nowrap">
                                <span class="status-badge {{ $car->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $car->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $car->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $car->id }}">
                                        <a href="{{ route('cars.info', $car->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route('cars.edit', $car->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="table-action-item text-danger"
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
                {{ $cars->firstItem() }}–{{ $cars->lastItem() }}
                / {{ $cars->total() }}
            </div>
            <div class="pagination-links">
                {{ $cars->links() }}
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
                        <label class="filter-label">DQN</label>
                        <input type="text" class="filter-input" id="filterDqn" placeholder="DQN nömrəsi">
                    </div>
                    <div class="filter-field">
                        <label class="filter-label">Marka</label>
                        <input type="text" class="filter-input" id="filterMarka" placeholder="Marka">
                    </div>
                    <div class="filter-field">
                        <label class="filter-label">Model</label>
                        <input type="text" class="filter-input" id="filterModel" placeholder="Model">
                    </div>
                    <div class="filter-field">
                        <label class="filter-label">İl (minimum)</label>
                        <input type="number" class="filter-input" id="filterYearMin" placeholder="2020" min="1900" max="2030">
                    </div>
                    <div class="filter-field">
                        <label class="filter-label">İl (maksimum)</label>
                        <input type="number" class="filter-input" id="filterYearMax" placeholder="2025" min="1900" max="2030">
                    </div>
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

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    $(document).ready(function() {
        let searchTimeout;

        // Success mesajı
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Uğurlu!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
        @endif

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
                url: "{{ route('cars.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#carsTableBody').html($(response).find('#carsTableBody').html());
                    $('#paginationContainer').html($(response).find('#paginationContainer').html());
                    $('#tableLoadingOverlay').hide();
                },
                error: function(xhr, status, error) {
                    $('#tableLoadingOverlay').hide();
                    console.error('Xəta:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Xəta!',
                        text: 'Məlumatlar yüklənərkən xəta baş verdi.'
                    });
                }
            });
        }

        // Refresh button
        $('#refreshBtn').on('click', function() {
            $('#searchInput').val('');
            filterTable('');
        });

        // Select all checkbox
        $('#selectAllCheckbox').on('change', function() {
            $('.item-checkbox').prop('checked', $(this).prop('checked'));
        });

        // Individual checkbox
        $(document).on('change', '.item-checkbox', function() {
            const totalCheckboxes = $('.item-checkbox').length;
            const checkedCheckboxes = $('.item-checkbox:checked').length;
            $('#selectAllCheckbox').prop('checked', totalCheckboxes === checkedCheckboxes);
        });
    });

    // Filter modal functions
    function closeFilterModal() {
        document.getElementById('filterModal').style.display = 'none';
    }

    function resetFilters() {
        document.getElementById('filterDqn').value = '';
        document.getElementById('filterMarka').value = '';
        document.getElementById('filterModel').value = '';
        document.getElementById('filterYearMin').value = '';
        document.getElementById('filterYearMax').value = '';
        document.getElementById('filterStatus').value = '';
    }

    function applyFilters() {
        // Filter tətbiqi
        const filters = {
            dqn: document.getElementById('filterDqn').value,
            marka: document.getElementById('filterMarka').value,
            model: document.getElementById('filterModel').value,
            year_min: document.getElementById('filterYearMin').value,
            year_max: document.getElementById('filterYearMax').value,
            status: document.getElementById('filterStatus').value
        };

        $('#tableLoadingOverlay').show();

        $.ajax({
            url: "{{ route('cars.index') }}",
            type: 'GET',
            data: filters,
            success: function(response) {
                $('#carsTableBody').html($(response).find('#carsTableBody').html());
                $('#paginationContainer').html($(response).find('#paginationContainer').html());
                $('#tableLoadingOverlay').hide();
                closeFilterModal();
            },
            error: function(xhr, status, error) {
                $('#tableLoadingOverlay').hide();
                console.error('Xəta:', error);
            }
        });
    }
</script>

</body>
</html>
