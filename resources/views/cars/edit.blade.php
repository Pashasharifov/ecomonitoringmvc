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

    <title>Avtomobili Redaktə Et</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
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

        .file-upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload-area:hover {
            border-color: #2196F3;
            background-color: #f5f5f5;
        }

        .file-upload-area.active {
            border-color: #2196F3;
            background-color: #e3f2fd;
        }

        .file-info {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 4px;
        }

        .file-info.show {
            display: block;
        }

        .current-file {
            padding: 10px;
            background-color: #e8f5e9;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .current-file a {
            color: #2196F3;
            text-decoration: none;
        }

        .current-file a:hover {
            text-decoration: underline;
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
        <button class="back-button" onclick="window.location.href='{{ route('cars.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: AVTOMOBİL</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('cars.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="carEditForm">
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

        <form id="carEditForm" method="POST" action="{{ route('cars.update', $car->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="detail-container">
                <!-- Avtomobil Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">AVTOMOBİL MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- Sol kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- DQN -->
                                <div class="form-group">
                                    <label class="form-label">
                                        DQN:
                                    </label>
                                    <input type="text"
                                           id="dqn"
                                           name="dqn"
                                           class="form-control main-form-field @error('dqn') is-invalid @enderror"
                                           value="{{ old('dqn', $car->dqn) }}"
                                           placeholder="99-XX-999">
                                    @error('dqn')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- İstifadəçi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> İSTİFADƏÇİ:
                                    </label>
                                    <select id="userSelect"
                                            name="user_id"
                                            class="form-select main-form-field @error('user_id') is-invalid @enderror"
                                            required>
                                        <option value="">Seçin...</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('user_id', $car->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->first_name }} {{ $user->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Şirkət -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ŞİRKƏT:
                                    </label>
                                    <select id="companySelect"
                                            name="company_id"
                                            class="form-select main-form-field @error('company_id') is-invalid @enderror"
                                            required>
                                        <option value="">Seçin...</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ old('company_id', $car->company_id) == $company->id ? 'selected' : '' }}>
                                                {{ $company->legal_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('company_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Marka -->
                                <div class="form-group">
                                    <label class="form-label">
                                        MARKA:
                                    </label>
                                    <input type="text"
                                           id="marka"
                                           name="marka"
                                           class="form-control main-form-field @error('marka') is-invalid @enderror"
                                           value="{{ old('marka', $car->marka) }}"
                                           placeholder="Mercedes, BMW...">
                                    @error('marka')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Model -->
                                <div class="form-group">
                                    <label class="form-label">
                                        MODEL:
                                    </label>
                                    <input type="text"
                                           id="model"
                                           name="model"
                                           class="form-control main-form-field @error('model') is-invalid @enderror"
                                           value="{{ old('model', $car->model) }}"
                                           placeholder="E-Class, X5...">
                                    @error('model')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- İl -->
                                <div class="form-group">
                                    <label class="form-label">
                                        İL:
                                    </label>
                                    <input type="number"
                                           id="year"
                                           name="year"
                                           class="form-control main-form-field @error('year') is-invalid @enderror"
                                           value="{{ old('year', $car->year) }}"
                                           min="1900"
                                           max="{{ date('Y') + 1 }}"
                                           placeholder="{{ date('Y') }}">
                                    @error('year')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sağ kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Boş çəki -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BOŞ ÇƏKİ (KG):
                                    </label>
                                    <input type="number"
                                           id="emptyWeight"
                                           name="empty_weight"
                                           step="0.01"
                                           class="form-control main-form-field @error('empty_weight') is-invalid @enderror"
                                           value="{{ old('empty_weight', $car->empty_weight) }}"
                                           placeholder="0.00">
                                    @error('empty_weight')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label class="form-label">
                                        STATUS:
                                    </label>
                                    <select id="statusSelect"
                                            name="status"
                                            class="form-select main-form-field @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status', $car->status) == 1 ? 'selected' : '' }}>Aktiv</option>
                                        <option value="0" {{ old('status', $car->status) == 0 ? 'selected' : '' }}>Deaktiv</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Qeyd -->
                                <div class="form-group">
                                    <label class="form-label">
                                        QEYD:
                                    </label>
                                    <textarea id="note"
                                              name="note"
                                              rows="4"
                                              class="form-control main-form-field @error('note') is-invalid @enderror"
                                              placeholder="Əlavə qeydlər...">{{ old('note', $car->note) }}</textarea>
                                    @error('note')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lisenziya Faylı -->
                                <div class="form-group">
                                    <label class="form-label">
                                        LİSENZİYA FAYLI:
                                    </label>

                                    @if($car->license_file)
                                        <div class="current-file">
                                            <div>
                                                <i class="material-icons" style="vertical-align: middle; font-size: 20px;">insert_drive_file</i>
                                                <span>Mövcud fayl:</span>
                                                <a href="{{ Storage::url($car->license_file) }}" target="_blank">
                                                    Bax / Yüklə
                                                </a>
                                            </div>
                                            <small class="text-muted">Yeni fayl yükləməklə əvvəlkini əvəz edəcəksiniz</small>
                                        </div>
                                    @endif

                                    <div class="file-upload-area" id="fileUploadArea">
                                        <i class="material-icons" style="font-size: 48px; color: #999;">cloud_upload</i>
                                        <p class="mt-2 mb-1">Faylı bura sürüşdürün və ya klikləyin</p>
                                        <small class="text-muted">PDF, JPG, PNG (Maksimum: 2MB)</small>
                                        <input type="file"
                                               id="licenseFile"
                                               name="license_file"
                                               class="d-none"
                                               accept=".pdf,.jpg,.jpeg,.png">
                                    </div>

                                    <div class="file-info" id="fileInfo">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="material-icons" style="vertical-align: middle;">insert_drive_file</i>
                                                <span id="fileName"></span>
                                                <small class="text-muted">(<span id="fileSize"></span>)</small>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-danger" id="removeFile">
                                                <i class="material-icons" style="font-size: 16px;">close</i>
                                            </button>
                                        </div>
                                    </div>

                                    @error('license_file')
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
        $(document).ready(function() {
        // Select2 initialization
        $('#userSelect, #companySelect, #statusSelect').select2({
            placeholder: 'Seçin...',
            allowClear: true,
            width: '100%'
        });

        // File upload handling
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('licenseFile');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const removeFileBtn = document.getElementById('removeFile');

        // Click to upload - vanilla JavaScript
        fileUploadArea.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        fileInput.click();
    });

        // Drag and drop
        fileUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.add('active');
    });

        fileUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.remove('active');
    });

        fileUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.remove('active');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
        // Transfer files to input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(files[0]);
        fileInput.files = dataTransfer.files;

        handleFileSelect(files[0]);
    }
    });

        // File input change
        fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
        handleFileSelect(this.files[0]);
    }
    });

        // Remove file
        if (removeFileBtn) {
        removeFileBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        fileInput.value = '';
        fileInfo.classList.remove('show');
        fileUploadArea.classList.remove('active');
    });
    }

        function handleFileSelect(file) {
        // Check file size (2MB = 2097152 bytes)
        if (file.size > 2097152) {
        Swal.fire({
        icon: 'error',
        title: 'Xəta',
        text: 'Fayl ölçüsü 2MB-dan çox ola bilməz!'
    });
        fileInput.value = '';
        return;
    }

        // Check file type
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
        Swal.fire({
        icon: 'error',
        title: 'Xəta',
        text: 'Yalnız PDF, JPG və PNG formatları qəbul edilir!'
    });
        fileInput.value = '';
        return;
    }

        // Show file info
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        fileInfo.classList.add('show');
        fileUploadArea.classList.add('active');
    }

        function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

        // Form validation
        $('#carEditForm').on('submit', function(e) {
        let isValid = true;

        // User validation
        if (!$('#userSelect').val()) {
        isValid = false;
        $('#userSelect').addClass('is-invalid');
    } else {
        $('#userSelect').removeClass('is-invalid');
    }

        // Company validation
        if (!$('#companySelect').val()) {
        isValid = false;
        $('#companySelect').addClass('is-invalid');
    } else {
        $('#companySelect').removeClass('is-invalid');
    }

        if (!isValid) {
        e.preventDefault();
        Swal.fire({
        icon: 'error',
        title: 'Xəta',
        text: 'Zəhmət olmasa bütün mütləq sahələri doldurun!'
    });
        return false;
    }

        // Show loading
        $('.btn-loading-spinner').show();
        $('.btn-text').text('Yadda saxlanır...');
        $('.btn-save').prop('disabled', true);
    });

        // Real-time validation
        $('#userSelect, #companySelect').on('change', function() {
        if ($(this).val()) {
        $(this).removeClass('is-invalid').addClass('is-valid');
    }
    });

        // Year validation
        $('#year').on('input', function() {
        const year = parseInt($(this).val());
        const currentYear = new Date().getFullYear();

        if (year < 1900 || year > currentYear + 1) {
        $(this).addClass('is-invalid');
    } else {
        $(this).removeClass('is-invalid').addClass('is-valid');
    }
    });

        // Weight validation
        $('#emptyWeight').on('input', function() {
        const weight = parseFloat($(this).val());

        if (weight < 0) {
        $(this).val(0);
    }
    });

        // DQN format validation
        $('#dqn').on('input', function() {
        let value = $(this).val().toUpperCase();
        value = value.replace(/[^0-9A-Z-]/g, '');
        $(this).val(value);
    });

        // Success message on load
        @if(session('success'))
        Swal.fire({
        icon: 'success',
        title: 'Uğurlu!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
        @endif
    });
</script>

</body>
</html>
