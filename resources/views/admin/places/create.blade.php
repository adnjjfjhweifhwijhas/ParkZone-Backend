@extends('layouts.admin')

@section('title', 'Ajouter une place | Smart Parking')
@section('page-title', 'Nouvelle Place')

@push('styles')
<style>
    .form-wrapper {
        max-width: 620px;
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

    .parking-context-banner {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 12px;
        background: var(--brand-light);
        border: 1px solid rgba(79, 70, 229, 0.22);
        margin-bottom: 22px;
    }

    .parking-context-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--bg-surface);
        color: var(--brand);
        font-size: 16px;
    }

    .parking-context-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--brand);
    }

    .parking-context-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .input-group-text {
        background-color: var(--bg-surface-2);
        border-color: var(--border-input);
        color: var(--text-muted);
    }

    .form-hint {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }
</style>
@endpush

@section('content')

<div class="form-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h2>Ajouter une place</h2>
            <p>Créez un nouvel emplacement dans ce parking.</p>
        </div>

        <a href="{{ route('admin.places.index', $parking->id) }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            <span>Retour</span>
        </a>
    </div>

    {{-- Carte formulaire --}}
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-card-icon">
                <i class="bi bi-plus-circle-fill"></i>
            </div>
            <div>
                <h4>Nouvelle place de stationnement</h4>
                <small>Définissez l'identifiant unique de la place.</small>
            </div>
        </div>

        <div class="form-card-body">

            {{-- Contexte Parking --}}
            <div class="parking-context-banner">
                <div class="parking-context-icon">
                    <i class="bi bi-p-square-fill"></i>
                </div>
                <div>
                    <div class="parking-context-label">Parking sélectionné</div>
                    <div class="parking-context-name">{{ $parking->name }}</div>
                </div>
            </div>

            <form action="{{ route('admin.places.store', $parking->id) }}" method="POST">
                @csrf

                <div class="mb-2">
                    <label for="place_number" class="form-label">
                        Numéro de place *
                    </label>

                    <div class="input-group has-validation">
                        <span class="input-group-text">
                            <i class="bi bi-car-front"></i>
                        </span>

                        <input type="text"
                               name="place_number"
                               id="place_number"
                               class="form-control @error('place_number') is-invalid @enderror"
                               placeholder="Exemple : A01"
                               value="{{ old('place_number') }}"
                               required
                               autofocus>

                        @error('place_number')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-hint">
                        Entrez le numéro ou code d'identification de la place (ex : A01, B12).
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.places.index', $parking->id) }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        <span>Retour aux places</span>
                    </a>

                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                        <i class="bi bi-check-lg"></i>
                        <span>Ajouter la place</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection