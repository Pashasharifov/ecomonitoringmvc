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

    <title>İstifadəçini Redaktə Et</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://test-gifas-reis.etsn.az/css/select2.min.css" rel="stylesheet">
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

        .input-with-icon.active .input-group-icon {
            color: #2196F3;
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
<!-- Sidebar -->
@include('layouts.aside')

<!-- Main Content -->
<main class="main-content">
    <!-- Form Header -->
    <div class="form-header">
        <button class="back-button" onclick="window.location.href='{{ route('users.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: İSTİFADƏÇİ</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('users.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="userEditForm">
                <span class="btn-loading-spinner" style="display: none;"></span>
                <span class="btn-text">Yadda saxla</span>
            </button>
        </div>
    </div>

    <!-- Form Content -->
    <div class="form-content">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Xəta!</strong> Formanı doldurun və yenidən cəhd edin.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="userEditForm" method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="detail-container">
                <!-- İstifadəçi Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">İSTİFADƏÇİ MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- Sol kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- FİN kod -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span>FİN:
                                    </label>
                                    <input type="text"
                                           id="fin_code"
                                           name="fin_code"
                                           class="form-control main-form-field"
                                           maxlength="7"
                                           pattern="[0-9][A-Z]{2}[0-9][A-Z]{3}"
                                           placeholder="AA12345"
                                           value="{{ old('fin_code', $user->fin_code) }}"
                                           required>
                                    @error('fin_code')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- AD -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> AD :
                                    </label>
                                    <input type="text"
                                           id="firstName"
                                           name="first_name"
                                           class="form-control main-form-field"
                                           value="{{ old('first_name', $user->first_name) }}"
                                           required>
                                    @error('first_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Soyad -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> SOYAD :
                                    </label>
                                    <input type="text"
                                           id="lastName"
                                           name="last_name"
                                           class="form-control main-form-field"
                                           value="{{ old('last_name', $user->last_name) }}"
                                           required>
                                    @error('last_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> EMAİL :
                                    </label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="form-control main-form-field"
                                           placeholder="ornek@mail.com"
                                           value="{{ old('email', $user->email) }}"
                                           required>
                                    @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Rol -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ROL :
                                    </label>
                                    <select id="roleSelect" name="role" class="form-select main-form-field" required>
                                        <option value="driver" {{ old('role', $user->role) == 'driver' ? 'selected' : '' }}>Sürücü</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="operator" {{ old('role', $user->role) == 'operator' ? 'selected' : '' }}>Operator</option>
                                    </select>
                                    @error('role')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sağ kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Ata adı -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ATA ADI :
                                    </label>
                                    <input type="text"
                                           id="fatherName"
                                           name="father_name"
                                           class="form-control main-form-field"
                                           value="{{ old('father_name', $user->father_name) }}"
                                           required>
                                    @error('father_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Şirkət -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ŞİRKƏT :
                                    </label>
                                    <select id="companySelect"
                                            name="company_id"
                                            class="form-select main-form-field"
                                            required>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>
                                                {{ $company->legal_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('company_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Doğum tarixi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> DOĞUM TARİXİ :
                                    </label>
                                    <input type="date"
                                           id="birthDate"
                                           name="birth_date"
                                           class="form-control main-form-field"
                                           value="{{ old('birth_date', $user->birth_date) }}"
                                           required>
                                    @error('birth_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Parol (opsional) -->
                                <div class="form-group">
                                    <label class="form-label">
                                        PAROL (boş buraxın, dəyişmək istəmirsinizsə):
                                    </label>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control main-form-field"
                                           minlength="8">
                                    @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Parolu təsdiqlə -->
                                <div class="form-group">
                                    <label class="form-label">
                                        PAROLU TƏSDİQLƏ:
                                    </label>
                                    <input type="password"
                                           id="confirmPassword"
                                           name="password_confirmation"
                                           class="form-control main-form-field"
                                           minlength="8">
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset("js/script.js") }}"></script>
</body>
</html>
