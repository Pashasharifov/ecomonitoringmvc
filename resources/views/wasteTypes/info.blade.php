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

    <title>TULLANTI TİPİ - {{ $wasteType->id }}</title>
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
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 12px;
            font-size: 13px;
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

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('waste-types.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            TULLANTI TİPİ - {{ $wasteType->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('waste-types.edit', $wasteType->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    <form action="{{ route('waste-types.toggle-status', $wasteType->id) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="detail-action-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                            <i class="material-icons">{{ $wasteType->status ? 'toggle_off' : 'toggle_on' }}</i>
                            {{ $wasteType->status ? 'Deaktiv et' : 'Aktiv et' }}
                        </button>
                    </form>
                    <form action="{{ route('waste-types.destroy', $wasteType->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Bu tullantı tipini silmək istədiyinizdən əminsiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="detail-action-item text-danger" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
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

            <!-- Tullantı Tipi Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Tullantı Tipi Məlumatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">İD:</div>
                            <div class="info-value">{{ $wasteType->id }}</div>

                            <div class="info-label">TULLANTI TİPİ:</div>
                            <div class="info-value">{{ $wasteType->name }}</div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $wasteType->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $wasteType->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ $wasteType->created_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ $wasteType->updated_at->format('d.m.Y H:i') }}</div>

                            @if($wasteType->description)
                                <div class="info-label">QEYD:</div>
                                <div class="info-value">{{ $wasteType->description }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset("js/script.js") }}"></script>

</body>
</html>
