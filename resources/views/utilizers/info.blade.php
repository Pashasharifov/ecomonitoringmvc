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

    <title>UTİLİZER - {{ $utilizer->id }}</title>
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
    </style>

    <link type="text/css" rel="stylesheet" id="dark-mode-custom-link"><link type="text/css" rel="stylesheet" id="dark-mode-general-link"><style lang="en" type="text/css" id="dark-mode-custom-style"></style><style lang="en" type="text/css" id="dark-mode-native-style"></style><style lang="en" type="text/css" id="dark-mode-native-sheet"></style>
</head>
<body>
@include('layouts.header')
<!-- Sidebar -->
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('utilizers.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            UTİLİZER - {{ $utilizer->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('utilizers.edit', $utilizer->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    <form action="{{ route('utilizers.toggle-status', $utilizer->id) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="detail-action-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;">
                            <i class="material-icons">{{ $utilizer->status ? 'toggle_off' : 'toggle_on' }}</i>
                            {{ $utilizer->status ? 'Deaktiv et' : 'Aktiv et' }}
                        </button>
                    </form>
                    <form action="{{ route('utilizers.destroy', $utilizer->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="detail-action-item text-danger" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;" onclick="return confirm('Silmək istədiyinizə əminsiniz?')">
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

            <!-- Utilizer Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Utilizer</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">AD:</div>
                            <div class="info-value">{{ $utilizer->name }}</div>

                            <div class="info-label">ÜNVAN:</div>
                            <div class="info-value">{{ $utilizer->address }}</div>

                            <div class="info-label">LATİTUDE:</div>
                            <div class="info-value">{{ $utilizer->latitude ?? 'N/A' }}</div>

                            <div class="info-label">LONGİTUDE:</div>
                            <div class="info-value">{{ $utilizer->longitude ?? 'N/A' }}</div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $utilizer->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $utilizer->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">ƏLAQƏ ŞƏXSİNİN TAM ADI:</div>
                            <div class="info-value">{{ $utilizer->contact_full_name }}</div>

                            <div class="info-label">VƏZİFƏ:</div>
                            <div class="info-value">{{ $utilizer->contact_position ?? 'N/A' }}</div>

                            <div class="info-label">TELEFON:</div>
                            <div class="info-value">{{ $utilizer->contact_phone ?? 'N/A' }}</div>

                            <div class="info-label">EMAİL:</div>
                            <div class="info-value">{{ $utilizer->contact_email ?? 'N/A' }}</div>

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($utilizer->created_at)->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($utilizer->updated_at)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deliveries Section (əgər deliveries varsa) -->
            @if($utilizer->deliveries->count() > 0)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Çatdırılmalar ({{ $utilizer->deliveries->count() }})</h3>
                    </div>

                    <div class="section-content">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>İD</th>
                                    <th>Tarix</th>
                                    <th>Status</th>
                                    <th>Əməliyyatlar</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($utilizer->deliveries as $delivery)
                                    <tr>
                                        <td>{{ $delivery->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($delivery->created_at)->format('d.m.Y H:i') }}</td>
                                        <td>
                                        <span class="status-badge {{ $delivery->status ? 'status-active' : 'status-inactive' }}">
                                            {{ $delivery->status ? 'Aktiv' : 'Deaktiv' }}
                                        </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('deliveries.show', $delivery->id) }}" class="btn btn-sm btn-info">
                                                <i class="material-icons" style="font-size: 14px;">visibility</i>
                                            </a>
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
<script src="{{ asset("js/script.js") }}"></script>
<script>
    function toggleDetailActionsMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById('detailActionsMenu');
        menu.classList.toggle('show');
    }

    // Kənara klik edəndə menunu bağla
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('detailActionsMenu');
        const btn = document.getElementById('detailActionsBtn');

        if (!menu.contains(event.target) && !btn.contains(event.target)) {
            menu.classList.remove('show');
        }
    });
</script>
<div style="all: initial; position: fixed !important; display: block !important; z-index: 2147483647 !important"></div>
</body>
</html>
