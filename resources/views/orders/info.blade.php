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

    <title>SİFARİŞ - {{ $order->id }}</title>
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
        .waste-type-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .waste-type-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .waste-type-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .waste-type-icon {
            background: #007bff;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .waste-type-name {
            font-weight: 600;
            font-size: 16px;
            color: #333;
        }
        .waste-type-details {
            display: flex;
            gap: 20px;
            padding: 10px 0;
        }
        .waste-detail-item {
            flex: 1;
        }
        .waste-detail-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .waste-detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }
        .status-badge.status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-badge.status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
        .special-case-alert {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .special-case-details {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 10px;
        }
        .special-case-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .special-case-item i {
            color: #856404;
            font-size: 18px;
        }
        .car-info-card {
            background: #e7f3ff;
            border: 1px solid #2196F3;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .car-info-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .car-icon {
            background: #2196F3;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('orders.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            SİFARİŞ - {{ $order->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('orders.edit', $order->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="detail-action-item text-danger"
                                style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; padding: 10px 16px;"
                                onclick="return confirm('Silmək istədiyinizə əminsiniz?')">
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

            <!-- Xüsusi Hal Alert -->
            @if($order->special_case)
                <div class="special-case-alert">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <i class="material-icons" style="color: #856404; font-size: 24px;">warning</i>
                        <strong style="font-size: 16px;">Xüsusi Hal Sifarişi</strong>
                    </div>

                    <div class="special-case-details">
                        @if($order->special_case_type)
                            <div class="special-case-item">
                                <i class="material-icons">category</i>
                                <span><strong>Növ:</strong> {{ $order->special_case_type }}</span>
                            </div>
                        @endif

                        @if($order->special_case_date)
                            <div class="special-case-item">
                                <i class="material-icons">event</i>
                                <span><strong>Tarix:</strong> {{ \Carbon\Carbon::parse($order->special_case_date)->format('d.m.Y H:i') }}</span>
                            </div>
                        @endif

                        @if($order->special_case_note)
                            <div class="special-case-item">
                                <i class="material-icons">note</i>
                                <span><strong>Qeyd:</strong> {{ $order->special_case_note }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Maşın Məlumatı Card -->
            @if($order->car)
                <div class="car-info-card">
                    <div class="car-info-header">
                        <div class="car-icon">
                            <i class="material-icons">directions_car</i>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 16px;">{{ $order->car->plate_number }}</div>
                            <div style="color: #666; font-size: 14px;">{{ $order->car->model }}</div>
                        </div>
                    </div>
                    @if($order->car->user)
                        <div style="display: flex; align-items: center; gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #90caf9;">
                            <i class="material-icons" style="color: #1976d2; font-size: 18px;">person</i>
                            <span style="font-size: 14px;">
                                <strong>Sürücü:</strong> {{ $order->car->user->first_name }} {{ $order->car->user->last_name }}
                            </span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Əsas Məlumatlar Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">ƏSAS MƏLUMATLAR</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">SİFARİŞ İD:</div>
                            <div class="info-value">{{ $order->id }}</div>

                            <div class="info-label">TƏŞKİLAT:</div>
                            <div class="info-value">{{ $order->organization->name ?? 'N/A' }}</div>

                            <div class="info-label">UTİLİZATOR:</div>
                            <div class="info-value">{{ $order->utilizer->name ?? 'N/A' }}</div>

                            <div class="info-label">MAŞIN:</div>
                            <div class="info-value">
                                @if($order->car)
                                    {{ $order->car->plate_number }} - {{ $order->car->model }}
                                @else
                                    <span style="color: #999;">Təyin edilməyib</span>
                                @endif
                            </div>

                            <div class="info-label">XÜSUSİ HAL:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $order->special_case ? 'status-active' : 'status-inactive' }}">
                                    {{ $order->special_case ? 'Bəli' : 'Xeyr' }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ $order->created_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ $order->updated_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tullantı Növləri Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">TULLANTI NÖVLƏRİ</h3>
                    <span class="badge bg-primary" style="margin-left: auto; margin-right: 10px;">
                        {{ $order->wasteTypes->count() }} növ
                    </span>
                </div>

                <div class="section-content">
                    @if($order->wasteTypes->count() > 0)
                        <div class="row">
                            @foreach($order->wasteTypes as $wasteType)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="waste-type-card">
                                        <div class="waste-type-header">
                                            <div class="waste-type-icon">
                                                <i class="material-icons">delete_outline</i>
                                            </div>
                                            <div class="waste-type-name">{{ $wasteType->name }}</div>
                                        </div>
                                        <div class="waste-type-details">
                                            <div class="waste-detail-item">
                                                <div class="waste-detail-label">Miqdar</div>
                                                <div class="waste-detail-value">
                                                    {{ number_format($wasteType->pivot->quantity, 2) }}
                                                </div>
                                            </div>
                                            <div class="waste-detail-item">
                                                <div class="waste-detail-label">Vahid</div>
                                                <div class="waste-detail-value">
                                                    @switch($wasteType->pivot->unit)
                                                        @case('kg')
                                                            Kiloqram
                                                            @break
                                                        @case('ton')
                                                            Ton
                                                            @break
                                                        @case('litr')
                                                            Litr
                                                            @break
                                                        @case('m3')
                                                            Kubmetr
                                                            @break
                                                        @case('ədəd')
                                                            Ədəd
                                                            @break
                                                        @default
                                                            {{ $wasteType->pivot->unit }}
                                                    @endswitch
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Ümumi statistika -->
                        <div class="alert alert-info mt-4" role="alert">
                            <i class="material-icons" style="vertical-align: middle;">info</i>
                            <strong>Ümumi:</strong>
                            {{ $order->wasteTypes->count() }} müxtəlif tullantı növü,
                            cəmi {{ number_format($order->wasteTypes->sum('pivot.quantity'), 2) }} vahid
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <i class="material-icons" style="vertical-align: middle;">warning</i>
                            Bu sifarişdə hələ tullantı növü əlavə edilməyib.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Təşkilat Məlumatları Section -->
            @if($order->organization)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">TƏŞKİLAT MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="info-row">
                            <div class="info-col">
                                <div class="info-label">TƏŞKİLAT ADI:</div>
                                <div class="info-value">{{ $order->organization->name }}</div>

                                @if(isset($order->organization->address))
                                    <div class="info-label">ÜNVAN:</div>
                                    <div class="info-value">{{ $order->organization->address }}</div>
                                @endif

                                @if(isset($order->organization->phone))
                                    <div class="info-label">TELEFON:</div>
                                    <div class="info-value">{{ $order->organization->phone }}</div>
                                @endif
                            </div>

                            <div class="info-col">
                                @if(isset($order->organization->email))
                                    <div class="info-label">EMAİL:</div>
                                    <div class="info-value">{{ $order->organization->email }}</div>
                                @endif

                                @if(isset($order->organization->contact_person))
                                    <div class="info-label">ƏLAQƏ ŞƏXSI:</div>
                                    <div class="info-value">{{ $order->organization->contact_person }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Utilizator Məlumatları Section -->
            @if($order->utilizer)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">UTİLİZATOR MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="info-row">
                            <div class="info-col">
                                <div class="info-label">UTİLİZATOR ADI:</div>
                                <div class="info-value">{{ $order->utilizer->name }}</div>

                                @if(isset($order->utilizer->address))
                                    <div class="info-label">ÜNVAN:</div>
                                    <div class="info-value">{{ $order->utilizer->address }}</div>
                                @endif

                                @if(isset($order->utilizer->phone))
                                    <div class="info-label">TELEFON:</div>
                                    <div class="info-value">{{ $order->utilizer->phone }}</div>
                                @endif
                            </div>

                            <div class="info-col">
                                @if(isset($order->utilizer->email))
                                    <div class="info-label">EMAİL:</div>
                                    <div class="info-value">{{ $order->utilizer->email }}</div>
                                @endif

                                @if(isset($order->utilizer->contact_person))
                                    <div class="info-label">ƏLAQƏ ŞƏXSI:</div>
                                    <div class="info-value">{{ $order->utilizer->contact_person }}</div>
                                @endif

                                @if(isset($order->utilizer->license_number))
                                    <div class="info-label">LİSENZİYA NÖMRƏSI:</div>
                                    <div class="info-value">{{ $order->utilizer->license_number }}</div>
                                @endif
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
<script src="{{ asset('js/script.js') }}"></script>
<script>
    function toggleDetailActionsMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById('detailActionsMenu');
        menu.classList.toggle('show');
    }

    // Klikləmə zamanı menyunu bağla
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('detailActionsMenu');
        const btn = document.getElementById('detailActionsBtn');

        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove('show');
        }
    });

    // Section toggle
    function toggleSection(header) {
        const section = header.parentElement;
        const content = section.querySelector('.section-content');
        const icon = header.querySelector('.section-icon');

        content.classList.toggle('collapsed');
        icon.textContent = content.classList.contains('collapsed') ? 'chevron_right' : 'expand_more';
    }
</script>

</body>
</html>
