<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>HƏRƏKƏT - {{ $action->id }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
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
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-active {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .status-inactive {
            background: #ffebee;
            color: #c62828;
        }
        .status-ongoing {
            background: #fff3e0;
            color: #ef6c00;
        }
        .map-container {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }
        .coordinate-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            background: #e3f2fd;
            border-radius: 6px;
            font-size: 13px;
            color: #1976d2;
            font-family: 'Courier New', monospace;
        }
        .info-card {
            background: #f5f5f5;
            padding: 16px;
            border-radius: 8px;
            margin-top: 12px;
        }
        .info-card-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .duration-info {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background: #fff;
            border-left: 4px solid #2196F3;
            border-radius: 4px;
            margin-top: 12px;
        }
    </style>
</head>
<body>
@include('layouts.header')
<!-- Sidebar -->
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('actions.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            HƏRƏKƏT - {{ $action->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('actions.edit', $action->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    @if(!$action->end_datetime)
                        <a href="javascript:void(0)" onclick="endAction()" class="detail-action-item">
                            <i class="material-icons">check_circle</i>
                            Başa çatdır
                        </a>
                    @endif
                    <form action="{{ route('actions.destroy', $action->id) }}" method="POST" style="display: inline;" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete()" class="detail-action-item text-danger"
                                style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                            <i class="material-icons">delete</i>
                            Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Content -->
    <div class="detail-content">
        <div class="detail-container">

            <!-- Əsas Məlumatlar Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Əsas Məlumatlar</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">AVTOMOBİL:</div>
                            <div class="info-value">
                                @if($action->car)
                                    <strong>{{ $action->car->name }}</strong> - {{ $action->car->plate_number }}
                                @else
                                    N/A
                                @endif
                            </div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                @if($action->end_datetime)
                                    <span class="status-badge status-inactive">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">check_circle</i>
                                        Başa çatıb
                                    </span>
                                @else
                                    <span class="status-badge status-ongoing">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">pending</i>
                                        Davam edir
                                    </span>
                                @endif
                            </div>

                            <div class="info-label">BAŞLAMA TARİXİ:</div>
                            <div class="info-value">{{ $action->start_datetime->format('d.m.Y H:i') }}</div>

                            <div class="info-label">BİTMƏ TARİXİ:</div>
                            <div class="info-value">
                                @if($action->end_datetime)
                                    {{ $action->end_datetime->format('d.m.Y H:i') }}
                                @else
                                    <span class="text-muted">Davam edir</span>
                                @endif
                            </div>

                            @if($action->end_datetime)
                                <div class="duration-info">
                                    <i class="material-icons" style="color: #2196F3;">schedule</i>
                                    <div>
                                        <strong>Müddət:</strong>
                                        {{ $action->start_datetime->diffForHumans($action->end_datetime, true) }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="info-col">
                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ $action->created_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ $action->updated_at->format('d.m.Y H:i') }}</div>

                            @if($action->ip_address)
                                <div class="info-label">IP ÜNVAN:</div>
                                <div class="info-value">
                                <span class="coordinate-badge">
                                    <i class="material-icons" style="font-size: 16px;">computer</i>
                                    {{ $action->ip_address }}
                                </span>
                                </div>
                            @endif

                            @if($action->user_agent)
                                <div class="info-label">USER AGENT:</div>
                                <div class="info-value">
                                    <small class="text-muted">{{ Str::limit($action->user_agent, 80) }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Başlama Koordinatları Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Başlama Koordinatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">LATİTUDE:</div>
                            <div class="info-value">
                                @if($action->start_latitude)
                                    <span class="coordinate-badge">
                                        <i class="material-icons" style="font-size: 16px;">location_on</i>
                                        {{ $action->start_latitude }}
                                    </span>
                                @else
                                    <span class="text-muted">Məlumat yoxdur</span>
                                @endif
                            </div>

                            <div class="info-label">LONGİTUDE:</div>
                            <div class="info-value">
                                @if($action->start_longitude)
                                    <span class="coordinate-badge">
                                        <i class="material-icons" style="font-size: 16px;">location_on</i>
                                        {{ $action->start_longitude }}
                                    </span>
                                @else
                                    <span class="text-muted">Məlumat yoxdur</span>
                                @endif
                            </div>

                            @if($action->start_latitude && $action->start_longitude)
                                <div class="info-card">
                                    <div class="info-card-title">
                                        <i class="material-icons">map</i>
                                        Xəritə Linki
                                    </div>
                                    <a href="https://www.google.com/maps?q={{ $action->start_latitude }},{{ $action->start_longitude }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i>
                                        Google Maps-də Aç
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="info-col">
                            @if($action->start_latitude && $action->start_longitude)
                                <div id="startMap" class="map-container"></div>
                            @else
                                <div class="alert alert-info">
                                    <i class="material-icons" style="vertical-align: middle;">info</i>
                                    Başlama koordinatları mövcud deyil
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bitmə Koordinatları Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Bitmə Koordinatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">LATİTUDE:</div>
                            <div class="info-value">
                                @if($action->end_latitude)
                                    <span class="coordinate-badge">
                                        <i class="material-icons" style="font-size: 16px;">location_on</i>
                                        {{ $action->end_latitude }}
                                    </span>
                                @else
                                    <span class="text-muted">Məlumat yoxdur</span>
                                @endif
                            </div>

                            <div class="info-label">LONGİTUDE:</div>
                            <div class="info-value">
                                @if($action->end_longitude)
                                    <span class="coordinate-badge">
                                        <i class="material-icons" style="font-size: 16px;">location_on</i>
                                        {{ $action->end_longitude }}
                                    </span>
                                @else
                                    <span class="text-muted">Məlumat yoxdur</span>
                                @endif
                            </div>

                            @if($action->end_latitude && $action->end_longitude)
                                <div class="info-card">
                                    <div class="info-card-title">
                                        <i class="material-icons">map</i>
                                        Xəritə Linki
                                    </div>
                                    <a href="https://www.google.com/maps?q={{ $action->end_latitude }},{{ $action->end_longitude }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i>
                                        Google Maps-də Aç
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="info-col">
                            @if($action->end_latitude && $action->end_longitude)
                                <div id="endMap" class="map-container"></div>
                            @else
                                <div class="alert alert-info">
                                    <i class="material-icons" style="vertical-align: middle;">info</i>
                                    Bitmə koordinatları mövcud deyil
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cari Koordinatlar Section -->
            @if($action->current_latitude && $action->current_longitude)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Cari Koordinatlar</h3>
                    </div>

                    <div class="section-content">
                        <div class="info-row">
                            <div class="info-col">
                                <div class="info-label">LATİTUDE:</div>
                                <div class="info-value">
                                <span class="coordinate-badge">
                                    <i class="material-icons" style="font-size: 16px;">my_location</i>
                                    {{ $action->current_latitude }}
                                </span>
                                </div>

                                <div class="info-label">LONGİTUDE:</div>
                                <div class="info-value">
                                <span class="coordinate-badge">
                                    <i class="material-icons" style="font-size: 16px;">my_location</i>
                                    {{ $action->current_longitude }}
                                </span>
                                </div>

                                <div class="info-card">
                                    <div class="info-card-title">
                                        <i class="material-icons">map</i>
                                        Xəritə Linki
                                    </div>
                                    <a href="https://www.google.com/maps?q={{ $action->current_latitude }},{{ $action->current_longitude }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i>
                                        Google Maps-də Aç
                                    </a>
                                </div>
                            </div>

                            <div class="info-col">
                                <div id="currentMap" class="map-container"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<!-- Leaflet for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Initialize maps
    $(document).ready(function() {
        // Start location map
        @if($action->start_latitude && $action->start_longitude)
        const startMap = L.map('startMap').setView([{{ $action->start_latitude }}, {{ $action->start_longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(startMap);
        L.marker([{{ $action->start_latitude }}, {{ $action->start_longitude }}])
            .addTo(startMap)
            .bindPopup('<b>Başlama Nöqtəsi</b><br>{{ $action->start_datetime->format('d.m.Y H:i') }}')
            .openPopup();
        @endif

        // End location map
        @if($action->end_latitude && $action->end_longitude)
        const endMap = L.map('endMap').setView([{{ $action->end_latitude }}, {{ $action->end_longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(endMap);
        L.marker([{{ $action->end_latitude }}, {{ $action->end_longitude }}])
            .addTo(endMap)
            .bindPopup('<b>Bitmə Nöqtəsi</b><br>{{ $action->end_datetime ? $action->end_datetime->format('d.m.Y H:i') : '' }}')
            .openPopup();
        @endif

        // Current location map
        @if($action->current_latitude && $action->current_longitude)
        const currentMap = L.map('currentMap').setView([{{ $action->current_latitude }}, {{ $action->current_longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(currentMap);
        L.marker([{{ $action->current_latitude }}, {{ $action->current_longitude }}])
            .addTo(currentMap)
            .bindPopup('<b>Cari Mövqe</b>')
            .openPopup();
        @endif
    });

    // End action function
    function endAction() {
        Swal.fire({
            title: 'Hərəkəti başa çatdırmaq istəyirsiniz?',
            text: "Cari lokasiya son nöqtə kimi qeyd olunacaq",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Bəli, başa çatdır',
            cancelButtonText: 'Ləğv et',
            confirmButtonColor: '#2196F3',
            cancelButtonColor: '#9e9e9e'
        }).then((result) => {
            if (result.isConfirmed) {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        $.ajax({
                            url: '/actions/{{ $action->id }}/end',
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                end_latitude: position.coords.latitude,
                                end_longitude: position.coords.longitude
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Uğurlu!',
                                    text: 'Hərəkət başa çatdırıldı',
                                    confirmButtonColor: '#2196F3'
                                }).then(() => location.reload());
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Xəta!',
                                    text: 'Xəta baş verdi',
                                    confirmButtonColor: '#f44336'
                                });
                            }
                        });
                    }, function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Xəta!',
                            text: 'Lokasiya məlumatı alına bilmədi',
                            confirmButtonColor: '#f44336'
                        });
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Xəta!',
                        text: 'Brauzer geolokasiya dəstəkləmir',
                        confirmButtonColor: '#f44336'
                    });
                }
            }
        });
    }

    // Confirm delete
    function confirmDelete() {
        Swal.fire({
            title: 'Silmək istədiyinizə əminsiniz?',
            text: "Bu əməliyyatı geri qaytara bilməzsiniz!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f44336',
            cancelButtonColor: '#9e9e9e',
            confirmButtonText: 'Bəli, sil',
            cancelButtonText: 'Ləğv et'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>

</body>
</html>
