<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>TƏŞKİLAT - {{ $organization->id }}</title>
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
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('organizations.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            TƏŞKİLAT - {{ $organization->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('organizations.edit', $organization->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Content -->
    <div class="detail-content">
        <div class="detail-container">

            <!-- Təşkilat Məlumatları Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Təşkilat Məlumatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">TƏŞKİLAT ADI:</div>
                            <div class="info-value">{{ $organization->name }}</div>

                            <div class="info-label">ÜNVAN:</div>
                            <div class="info-value">{{ $organization->address }}</div>

                            <div class="info-label">ENLİK (LATITUDE):</div>
                            <div class="info-value">{{ $organization->latitude ?? 'N/A' }}</div>

                            <div class="info-label">UZUNLUQ (LONGITUDE):</div>
                            <div class="info-value">{{ $organization->longitude ?? 'N/A' }}</div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $organization->status ? 'status-active' : 'status-inactive' }}">
                                    {{ $organization->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">ƏLAQƏ ŞƏXSİ:</div>
                            <div class="info-value">{{ $organization->contact_full_name }}</div>

                            <div class="info-label">VƏZİFƏ:</div>
                            <div class="info-value">{{ $organization->contact_position ?? 'N/A' }}</div>

                            <div class="info-label">TELEFON:</div>
                            <div class="info-value">{{ $organization->contact_phone ?? 'N/A' }}</div>

                            <div class="info-label">EMAIL:</div>
                            <div class="info-value">{{ $organization->contact_email ?? 'N/A' }}</div>

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($organization->created_at)->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($organization->updated_at)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Əlaqəli Sifarişlər Section (əgər varsa) -->
            @if($organization->orders->count() > 0)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Əlaqəli Sifarişlər ({{ $organization->orders->count() }})</h3>
                    </div>

                    <div class="section-content">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>İD</th>
                                    <th>Sifariş Nömrəsi</th>
                                    <th>Status</th>
                                    <th>Tarix</th>
                                    <th>Əməliyyat</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($organization->orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->order_number ?? 'N/A' }}</td>
                                        <td>
                                        <span class="status-badge {{ $order->status ? 'status-active' : 'status-inactive' }}">
                                            {{ $order->status_text ?? 'N/A' }}
                                        </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="material-icons" style="font-size: 16px;">visibility</i>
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
<script src="{{ asset('js/script.js') }}"></script>
<script>
    function toggleDetailActionsMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById('detailActionsMenu');
        menu.classList.toggle('show');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('detailActionsMenu');
        if (menu && !event.target.closest('.detail-actions-dropdown')) {
            menu.classList.remove('show');
        }
    });

    function toggleSection(header) {
        const section = header.closest('.form-section');
        const content = section.querySelector('.section-content');
        const icon = header.querySelector('.section-icon');

        section.classList.toggle('collapsed');

        if (section.classList.contains('collapsed')) {
            content.style.display = 'none';
            icon.textContent = 'chevron_right';
        } else {
            content.style.display = 'block';
            icon.textContent = 'expand_more';
        }
    }
</script>

</body>
</html>
