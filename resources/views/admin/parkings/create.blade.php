@extends('layouts.admin')

@section('title', 'Ajouter un Parking | Smart Parking')
@section('page-title', 'Nouveau Parking')

@push('styles')
<style>
    .form-wrapper {
        max-width: 860px;
        margin: 0 auto;
    }

    .page-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .page-header h2 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin: 0 0 4px;
        color: var(--text-primary);
    }

    .page-header p {
        margin: 0;
        font-size: 13.5px;
        color: var(--text-muted);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        transition: all 0.15s ease;
    }

    .btn-back:hover {
        background: var(--bg-surface-2);
        color: var(--text-primary);
    }

    .form-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid var(--border-color);
        background: var(--bg-surface-2);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .form-card-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: var(--brand-light);
        color: var(--brand);
        font-size: 19px;
    }

    .form-card-header h4 {
        font-size: 15.5px;
        font-weight: 700;
        margin: 0 0 2px;
        color: var(--text-primary);
    }

    .form-card-header small {
        font-size: 12.5px;
        color: var(--text-muted);
    }

    .form-card-body {
        padding: 26px;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section {
        margin-bottom: 26px;
    }

    .input-group-text {
        background-color: var(--bg-surface-2);
        border-color: var(--border-input);
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .upload-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 26px 20px;
        border: 1.5px dashed var(--border-input);
        border-radius: 12px;
        background: var(--bg-surface-2);
        cursor: pointer;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .upload-zone:hover {
        border-color: var(--brand);
        background: var(--brand-light);
    }

    .upload-zone-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        color: var(--brand);
        font-size: 20px;
        margin-bottom: 10px;
    }

    .upload-zone-title {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-primary);
    }

    .upload-zone-hint {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 3px;
    }

    .preview-box {
        display: none;
        margin-top: 16px;
        padding: 12px;
        border-radius: 12px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        align-items: center;
        gap: 14px;
    }

    .preview-box.active {
        display: flex;
    }

    .preview-box img {
        width: 140px;
        height: 92px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid var(--border-color);
        flex-shrink: 0;
    }

    .preview-meta {
        min-width: 0;
        flex: 1;
    }

    .preview-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .preview-size {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .alert-pro-success {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 12px;
        background: var(--badge-bg);
        color: var(--badge-fg);
        border: 1px solid var(--badge-border);
        font-size: 13.5px;
        font-weight: 500;
        margin-bottom: 20px;
    }

    .alert-pro-danger {
        padding: 14px 18px;
        border-radius: 12px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.25);
        font-size: 13px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')

<div class="form-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h2>Ajouter un Parking</h2>
            <p>Renseignez les coordonnées, la capacité d'accueil et la photo du site.</p>
        </div>

        <a href="{{ route('admin.parkings.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            <span>Retour aux parkings</span>
        </a>
    </div>

    {{-- Erreurs de validation --}}
    @if ($errors->any())
        <div class="alert-pro-danger">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Veuillez corriger les erreurs suivantes :
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Succès --}}
    @if(session('success'))
        <div class="alert-pro-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Carte formulaire --}}
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-card-icon">
                <i class="bi bi-p-square-fill"></i>
            </div>
            <div>
                <h4>Fiche du nouveau parking</h4>
                <small>Tous les champs marqués d'un astérisque (*) sont obligatoires.</small>
            </div>
        </div>

        <div class="form-card-body">

            <form method="POST"
                  action="{{ route('admin.parkings.store') }}"
                  enctype="multipart/form-data">

                @csrf

                {{-- SECTION 1 : INFORMATIONS GÉNÉRALES --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-info-circle"></i>
                        <span>Informations générales</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">Nom du parking *</label>
                            <input type="text"
                                   class="form-control"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Ex: Parking Al Massira"
                                   required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Ville *</label>
                            <input type="text"
                                   class="form-control"
                                   name="city"
                                   value="{{ old('city') }}"
                                   placeholder="Ex: Essaouira"
                                   required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Adresse complète *</label>
                            <input type="text"
                                   class="form-control"
                                   name="address"
                                   value="{{ old('address') }}"
                                   placeholder="Ex: Avenue Mohammed V, Quartier Administratif"
                                   required>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2 : GÉOLOCALISATION GPS --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-geo-alt"></i>
                        <span>Coordonnées GPS</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Latitude *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-compass"></i></span>
                                <input type="number"
                                       step="any"
                                       class="form-control"
                                       name="latitude"
                                       value="{{ old('latitude') }}"
                                       placeholder="31.5085"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Longitude *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-compass"></i></span>
                                <input type="number"
                                       step="any"
                                       class="form-control"
                                       name="longitude"
                                       value="{{ old('longitude') }}"
                                       placeholder="-9.7595"
                                       required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3 : CAPACITÉ & TARIFICATION --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-sliders"></i>
                        <span>Capacité & Tarification</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Total de places *</label>
                            <input type="number"
                                   class="form-control"
                                   name="total_places"
                                   value="{{ old('total_places') }}"
                                   min="1"
                                   placeholder="120"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Places disponibles *</label>
                            <input type="number"
                                   class="form-control"
                                   name="available_places"
                                   value="{{ old('available_places') }}"
                                   min="0"
                                   placeholder="120"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Prix par heure *</label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       name="price_per_hour"
                                       value="{{ old('price_per_hour') }}"
                                       min="0"
                                       placeholder="10"
                                       required>
                                <span class="input-group-text">DH / h</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 4 : PHOTO DU PARKING --}}
                <div class="form-section mb-4">
                    <div class="form-section-title">
                        <i class="bi bi-image"></i>
                        <span>Image du parking</span>
                    </div>

                    <label for="image" class="upload-zone">
                        <div class="upload-zone-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <div class="upload-zone-title">Cliquez pour importer une image</div>
                        <div class="upload-zone-hint">Formats acceptés : JPG, PNG, WEBP — Maximum 2 MB</div>
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="d-none"
                           accept="image/jpeg,image/png,image/webp">

                    <div class="preview-box" id="previewBox">
                        <img id="imagePreview" src="" alt="Aperçu du parking">
                        <div class="preview-meta">
                            <div class="preview-name" id="previewName"></div>
                            <div class="preview-size" id="previewSize"></div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="form-actions">
                    <a href="{{ route('admin.parkings.index') }}" class="btn-back">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                        <i class="bi bi-check-lg"></i>
                        <span>Ajouter le parking</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const previewBox = document.getElementById('previewBox');
        const previewName = document.getElementById('previewName');
        const previewSize = document.getElementById('previewSize');

        if (!imageInput) return;

        imageInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                imagePreview.src = URL.createObjectURL(file);
                previewName.textContent = file.name;
                previewSize.textContent = (file.size / 1024).toFixed(1) + ' Ko';
                previewBox.classList.add('active');
            } else {
                previewBox.classList.remove('active');
                imagePreview.src = '';
            }
        });
    })();
</script>
@endpush