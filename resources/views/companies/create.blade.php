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

    <title>Yeni Şirkət</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .is-invalid {
            border-color: #dc3545 !important;
            padding-right: calc(1.5em + 0.75rem);
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc3545;
        }
        .invalid-feedback.d-block {
            display: block !important;
        }
        .is-valid {
            border-color: #28a745 !important;
        }
        .required-star {
            color: #dc3545;
            margin-right: 4px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }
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
        .status-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-top: 10px;
        }
        .status-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .status-checkbox label {
            margin: 0;
            cursor: pointer;
            user-select: none;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<!-- Main Content -->
<main class="main-content">
    <!-- Form Header -->
    <div class="form-header">
        <button class="back-button" onclick="window.location.href='{{ route('companies.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">ƏLAVƏ ET: ŞİRKƏT</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('companies.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="companyCreateForm">
                <span class="btn-loading-spinner" style="display: none;"></span>
                <span class="btn-text">Təsdiq et</span>
            </button>
        </div>
    </div>

    <!-- Form Content -->
    <div class="form-content">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Xəta!</strong> Formanı düzgün doldurun və yenidən cəhd edin.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="companyCreateForm" method="POST" action="{{ route('companies.store') }}">
            @csrf
            <div class="detail-container">
                <!-- Company Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">ŞİRKƏT MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- VÖEN -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span>VÖEN:
                                    </label>
                                    <input type="text"
                                           id="voen"
                                           name="voen"
                                           class="form-control main-form-field @error('voen') is-invalid @enderror"
                                           value="{{ old('voen') }}"
                                           maxlength="10"
                                           pattern="[0-9]{10}"
                                           placeholder="1234567890"
                                           required>
                                    <small class="form-text text-muted">10 rəqəmdən ibarət VÖEN daxil edin</small>
                                    @error('voen')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label class="form-label">Status:</label>
                                    <div class="status-checkbox">
                                        <input type="checkbox"
                                               id="status"
                                               name="status"
                                               value="1"
                                            {{ old('status', 1) ? 'checked' : '' }}>
                                        <label for="status">Şirkət aktiv statusdadır</label>
                                    </div>
                                    <small class="form-text text-muted">Aktiv şirkətlər sistemdə istifadə edilə bilər</small>
                                </div>
                            </div>

                            <!-- Hüquqi Ad -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span>HÜQUQİ AD:
                                    </label>
                                    <input type="text"
                                           id="legalName"
                                           name="legal_name"
                                           class="form-control main-form-field @error('legal_name') is-invalid @enderror"
                                           value="{{ old('legal_name') }}"
                                           maxlength="255"
                                           placeholder="Şirkətin tam hüquqi adı"
                                           required>
                                    @error('legal_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>
</body>
</html>
