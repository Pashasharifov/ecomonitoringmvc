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

    <title>SOS | «GEOLOJİ İNFORMASİYA FONDU» ALT SİSTEMİ</title>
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

        .coordinates {
            font-family: 'Courier New', monospace;
            font-size: 0.85em;
            color: #666;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content" id="mainContent">
    <div class="table-section">
        <div class="table-header">
            <h2 class="table-title">SOS Siyahısı</h2>
            <div class="table-actions">
{{--                <a href="{{ route("sos.create") }}" class="btn-action btn-primary">--}}
{{--                    <i class="material-icons">add</i>--}}
{{--                    Əlavə et--}}
{{--                </a>--}}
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
                        <th class="sortable resizable" data-sort="user">
                            İstifadəçi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="car">
                            Avtomobil
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="start_datetime">
                            Başlama Tarixi
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="start_coordinates">
                            Başlama Koordinatları
                            <i class="material-icons sort-icon">unfold_more</i>
                            <div class="resize-handle"></div>
                        </th>
                        <th class="sortable resizable" data-sort="current_coordinates">
                            Cari Koordinatlar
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
                    <tbody id="sosTableBody">
                    @foreach($sosList as $sos)
                        <tr>
                            <td>
                                <input type="checkbox" class="item-checkbox" value="{{ $sos->id }}">
                            </td>
                            <td class="text-nowrap">{{ $sos->id }}</td>
                            <td class="text-nowrap">{{ $sos->user->name }}</td>
                            <td class="text-nowrap">{{ $sos->car->brand }} {{ $sos->car->model }}</td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($sos->start_datetime)->format('d.m.Y H:i') }}</td>
                            <td class="coordinates text-nowrap">
                                @if($sos->start_latitude && $sos->start_longitude)
                                    {{ number_format($sos->start_latitude, 6) }}, {{ number_format($sos->start_longitude, 6) }}
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td class="coordinates text-nowrap">
                                @if($sos->current_latitude && $sos->current_longitude)
                                    {{ number_format($sos->current_latitude, 6) }}, {{ number_format($sos->current_longitude, 6) }}
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($sos->end_datetime)
                                    <span class="status-badge status-inactive">Tamamlandı</span>
                                @else
                                    <span class="status-badge status-active">Aktiv</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions-dropdown">
                                    <button class="btn-action tableActionsBtn" onclick="toggleCatalogMenu(event, {{ $sos->id }})">
                                        <i class="material-icons">more_vert</i>
                                    </button>
                                    <div class="catalog-dropdown-menu table-actions-menu" id="catalogMenu-{{ $sos->id }}">
                                        <a href="{{ route("sos.show", $sos->id) }}" class="table-action-item">
                                            <i class="material-icons">visibility</i>
                                            Bax
                                        </a>
                                        <a href="{{ route("sos.edit", $sos->id) }}" class="table-action-item">
                                            <i class="material-icons">edit</i>
                                            Düzəliş et
                                        </a>
                                        <form action="{{ route('sos.destroy', $sos->id) }}" method="POST" style="display: inline;">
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
                {{ $sosList->firstItem() }}–{{ $sosList->lastItem() }}
                / {{ $sosList->total() }}
            </div>

            <div class="pagination-links">
                {{ $sosList->links() }}
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset("js/script.js") }}"></script>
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
                url: "{{ route('sos.index') }}",
                type: 'GET',
                data: {
                    search: search
                },
                success: function(response) {
                    $('#sosTableBody').html($(response).find('#sosTableBody').html());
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
    });
</script>
</body>
</html>
