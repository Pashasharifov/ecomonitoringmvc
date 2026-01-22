<!DOCTYPE html>
<html lang="az">
<head>
    <style>
        body {
            transition: opacity ease-in 0.2s;
        }
        body[unresolved] {
            opacity: 0;
            display: block;
            overflow: hidden;
            position: relative;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>ŞİRKƏT - {{ $company->id }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .material-icons.sort-icon {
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
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        .status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }
        .uuid-value {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #666;
            word-break: break-all;
        }
        .stats-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stats-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .stats-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e3f2fd;
            color: #1976d2;
        }
        .stats-content h4 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }
        .stats-content p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('companies.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            ŞİRKƏT - {{ $company->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('companies.edit', $company->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ $company->legal_name }} şirkətini silmək istədiyinizə əminsiniz?')">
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

            <!-- Company Information Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Şirkət Məlumatları</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">İD:</div>
                            <div class="info-value">{{ $company->id }}</div>

                            <div class="info-label">VÖEN:</div>
                            <div class="info-value">{{ $company->voen }}</div>

                            <div class="info-label">HÜQUQİ AD:</div>
                            <div class="info-value">{{ $company->legal_name }}</div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $company->status ? 'status-active' : 'status-inactive' }}">
                                    <i class="material-icons" style="font-size: 16px;">
                                        {{ $company->status ? 'check_circle' : 'cancel' }}
                                    </i>
                                    {{ $company->status ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">UUID:</div>
                            <div class="info-value uuid-value">{{ $company->uuid }}</div>

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ $company->created_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ $company->updated_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">YENİLƏNMƏDƏN KEÇƏN MÜDDƏT:</div>
                            <div class="info-value">{{ $company->updated_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Statistika</h3>
                </div>

                <div class="section-content">
                    <div class="stats-card">
                        <div class="stats-item">
                            <div class="stats-icon" style="background: #e8f5e9; color: #2e7d32;">
                                <i class="material-icons">people</i>
                            </div>
                            <div class="stats-content">
                                <h4>{{ $company->users->count() }}</h4>
                                <p>Əməkdaş sayı</p>
                            </div>
                        </div>

                        <div class="stats-item">
                            <div class="stats-icon" style="background: #fff3e0; color: #f57c00;">
                                <i class="material-icons">directions_car</i>
                            </div>
                            <div class="stats-content">
                                <h4>{{ $company->cars->count() }}</h4>
                                <p>Avtomobil sayı</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Section -->
            @if($company->users->count() > 0)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Əməkdaşlar ({{ $company->users->count() }})</h3>
                    </div>

                    <div class="section-content">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>İD</th>
                                    <th>Ad Soyad</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Status</th>
                                    <th>Əməliyyatlar</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($company->users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @switch($user->role)
                                                @case('admin') Admin @break
                                                @case('operator') Operator @break
                                                @case('driver') Sürücü @break
                                                @default {{ $user->role }}
                                            @endswitch
                                        </td>
                                        <td>
                                        <span class="status-badge {{ $user->status ? 'status-active' : 'status-inactive' }}" style="font-size: 12px; padding: 4px 8px;">
                                            {{ $user->status ? 'Aktiv' : 'Deaktiv' }}
                                        </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('users.info', $user->id) }}" class="btn btn-sm btn-primary">
                                                <i class="material-icons" style="font-size: 16px; vertical-align: middle;">visibility</i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Əməkdaşlar</h3>
                    </div>

                    <div class="section-content">
                        <div class="alert alert-info" role="alert">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 8px;">info</i>
                            Bu şirkətə bağlı heç bir əməkdaş yoxdur.
                        </div>
                    </div>
                </div>
            @endif

            <!-- Cars Section -->
            @if($company->cars->count() > 0)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Avtomobillər ({{ $company->cars->count() }})</h3>
                    </div>

                    <div class="section-content">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>İD</th>
                                    <th>Dövlət Nömrəsi</th>
                                    <th>Marka</th>
                                    <th>Model</th>
                                    <th>Status</th>
                                    <th>Əməliyyatlar</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($company->cars as $car)
                                    <tr>
                                        <td>{{ $car->id }}</td>
                                        <td>{{ $car->dqn ?? 'N/A' }}</td>
                                        <td>{{ $car->marka ?? 'N/A' }}</td>
                                        <td>{{ $car->model ?? 'N/A' }}</td>
                                        <td>
                                        <span class="status-badge {{ $car->status ? 'status-active' : 'status-inactive' }}" style="font-size: 12px; padding: 4px 8px;">
                                            {{ $car->status ? 'Aktiv' : 'Deaktiv' }}
                                        </span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary">
                                                <i class="material-icons" style="font-size: 16px; vertical-align: middle;">visibility</i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Avtomobillər</h3>
                    </div>

                    <div class="section-content">
                        <div class="alert alert-info" role="alert">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 8px;">info</i>
                            Bu şirkətə bağlı heç bir avtomobil yoxdur.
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
</body>
</html>
