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

    <title>AVTOMOBİL - {{ $car->id }}</title>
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
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
        }

        .status-badge.status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-badge.status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }

        .file-download-card {
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        .file-download-card .file-icon {
            font-size: 48px;
            color: #2196F3;
            margin-right: 15px;
        }

        .file-download-card .file-details {
            flex: 1;
        }

        .file-download-card .file-name {
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }

        .file-download-card .file-meta {
            font-size: 13px;
            color: #666;
        }

        .file-download-card .download-btn {
            padding: 8px 16px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.3s;
        }

        .file-download-card .download-btn:hover {
            background-color: #1976D2;
        }

        .no-file-message {
            padding: 15px;
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 4px;
            color: #856404;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
@include('layouts.header')
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('cars.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            AVTOMOBİL - {{ $car->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('cars.edit', $car->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="detail-action-item text-danger"
                                style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;"
                                onclick="return confirm('Bu avtomobili silmək istədiyinizdən əminsiniz?')">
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

            <!-- Avtomobil Əsas Məlumatlar Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Avtomobil Məlumatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">DQN:</div>
                            <div class="info-value">{{ $car->dqn ?? '-' }}</div>

                            <div class="info-label">MARKA:</div>
                            <div class="info-value">{{ $car->marka ?? '-' }}</div>

                            <div class="info-label">MODEL:</div>
                            <div class="info-value">{{ $car->model ?? '-' }}</div>

                            <div class="info-label">İL:</div>
                            <div class="info-value">{{ $car->year ?? '-' }}</div>

                            <div class="info-label">BOŞ ÇƏKİ (KG):</div>
                            <div class="info-value">
                                {{ $car->empty_weight ? number_format($car->empty_weight, 2) . ' kg' : '-' }}
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $car->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $car->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </div>

                            <div class="info-label">İSTİFADƏÇİ:</div>
                            <div class="info-value">
                                {{ $car->user->first_name ?? '-' }} {{ $car->user->last_name ?? '' }}
                            </div>

                            <div class="info-label">ŞİRKƏT:</div>
                            <div class="info-value">{{ $car->company->legal_name ?? '-' }}</div>

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($car->created_at)->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($car->updated_at)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Qeyd Section -->
            @if($car->note)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Qeyd</h3>
                    </div>

                    <div class="section-content">
                        <div class="info-row">
                            <div class="info-col" style="width: 100%;">
                                <div class="info-value">{{ $car->note }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Lisenziya Faylı Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Lisenziya Faylı</h3>
                </div>

                <div class="section-content">
                    @if($car->license_file)
                        <div class="file-download-card">
                            <i class="material-icons file-icon">insert_drive_file</i>
                            <div class="file-details">
                                <div class="file-name">Lisenziya Faylı</div>
                                <div class="file-meta">
                                    <i class="material-icons" style="font-size: 14px; vertical-align: middle;">access_time</i>
                                    Yüklənib: {{ \Carbon\Carbon::parse($car->updated_at)->format('d.m.Y H:i') }}
                                </div>
                            </div>
                            <a href="{{ Storage::url($car->license_file) }}"
                               target="_blank"
                               class="download-btn">
                                <i class="material-icons" style="font-size: 18px;">download</i>
                                Yüklə / Bax
                            </a>
                        </div>
                    @else
                        <div class="no-file-message">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 5px;">info</i>
                            Lisenziya faylı yüklənməyib
                        </div>
                    @endif
                </div>
            </div>

            <!-- Əlaqəli Əməliyyatlar Section -->
            @if($car->actions && $car->actions->count() > 0)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Əlaqəli Əməliyyatlar</h3>
                    </div>

                    <div class="section-content">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Əməliyyat Adı</th>
                                    <th>Tarix</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($car->actions as $index => $action)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $action->name ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($action->created_at)->format('d.m.Y H:i') }}</td>
                                        <td>
                                        <span class="status-badge {{ $action->status ? 'status-active' : 'status-inactive' }}">
                                            {{ $action->status ? 'Aktiv' : 'Deaktiv' }}
                                        </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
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

<script>
    // Toggle detail actions menu
    function toggleDetailActionsMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById('detailActionsMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Close menu when clicking outside
    document.addEventListener('click', function() {
        const menu = document.getElementById('detailActionsMenu');
        if (menu) {
            menu.style.display = 'none';
        }
    });

    // Toggle section
    function toggleSection(header) {
        const section = header.closest('.form-section');
        const content = section.querySelector('.section-content');
        const icon = header.querySelector('.section-icon');

        if (content.style.display === 'none') {
            content.style.display = 'block';
            icon.textContent = 'expand_more';
        } else {
            content.style.display = 'none';
            icon.textContent = 'chevron_right';
        }
    }

    // Success message
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Uğurlu!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
    @endif
</script>

</body>
</html>
