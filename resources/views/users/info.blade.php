<html lang="az"><head><style>body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title> ƏMƏKDAŞ - {{ $user->id }}</title>
    <meta name="csrf-token" content="kocYlfSQ30Oc37NLG87cX4fL0K9MuaEDPj7iFxqK">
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
        <button class="back-button" onclick="window.location.href='{{ route('users.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            ƏMƏKDAŞ - {{ $user->id }}
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route("users.edit", $user->id) }}" class="detail-action-item">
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

            <!-- User Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Əməkdaş</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">FİN:</div>
                            <div class="info-value">{{ $user->fin_code }}</div>

                            <div class="info-label">AD:</div>
                            <div class="info-value">{{ $user->first_name }}</div>

                            <div class="info-label">SOYAD:</div>
                            <div class="info-value">{{ $user->last_name }}</div>

                            <div class="info-label">ATA ADI:</div>
                            <div class="info-value">{{ $user->father_name }}</div>

                            <div class="info-label">DOĞUM TARİXİ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($user->birth_date)->format('d.m.Y') }}</div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">EMAİL:</div>
                            <div class="info-value">{{ $user->email }}</div>

                            <div class="info-label">ROL:</div>
                            <div class="info-value">
                                @switch($user->role)
                                    @case('admin')
                                        Admin
                                        @break
                                    @case('operator')
                                        Operator
                                        @break
                                    @case('driver')
                                        Sürücü
                                        @break
                                    @default
                                        {{ $user->role }}
                                @endswitch
                            </div>
                            <div class="info-label">ŞİRKƏT:</div>
                            <div class="info-value">{{ $user->company->legal_name ?? 'N/A' }}</div>

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($user->created_at)->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($user->updated_at)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>
<script>

</script>
<div style="all: initial; position: fixed !important; display: block !important; z-index: 2147483647 !important"></div></body></html>
