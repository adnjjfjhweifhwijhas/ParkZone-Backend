@extends('layouts.admin')

@section('title', 'Gestion des places | Smart Parking')
@section('page-title', 'Gestion des Places')

@push('styles')
<style>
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

    .page-header-sub {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: var(--text-muted);
        margin: 0;
    }

    .parking-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 8px;
        background: var(--brand-light);
        color: var(--brand);
        font-size: 12.5px;
        font-weight: 600;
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

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .mini-stat {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 16px 18px;
        box-shadow: var(--card-shadow);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .mini-stat-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        font-size: 17px;
    }

    .mini-stat-value {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.1;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }

    .mini-stat-label {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .alert-pro-success {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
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

    .panel-table {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .panel-table-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .panel-table-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .count-pill {
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        background: var(--brand-light);
        color: var(--brand);
    }

    .live-sync-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        padding: 5px 11px;
        border-radius: 999px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
    }

    .live-sync-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
    }

    .panel-table .table-responsive {
        border: 0;
        border-radius: 0;
    }

    .id-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
    }

    .place-number-cell {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .place-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        color: var(--brand);
        font-size: 15px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-available {
        background: rgba(16, 185, 129, 0.14);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.28);
    }

    .status-reserved {
        background: rgba(245, 158, 11, 0.14);
        color: #d97706;
        border: 1px solid rgba(245, 158, 11, 0.28);
    }

    .status-occupied {
        background: rgba(239, 68, 68, 0.14);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.28);
    }

    .action-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid var(--border-color);
        background: var(--bg-surface-2);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-action:hover {
        transform: translateY(-1px);
    }

    .btn-action-edit:hover {
        background: rgba(245, 158, 11, 0.14);
        color: #d97706;
        border-color: transparent;
    }

    .btn-action-delete:hover {
        background: rgba(239, 68, 68, 0.14);
        color: #ef4444;
        border-color: transparent;
    }

    .empty-state {
        padding: 52px 20px;
        text-align: center;
        color: var(--text-muted);
    }

    .empty-state-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 14px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        font-size: 26px;
        color: var(--text-muted);
    }
</style>
@endpush

@section('content')

@php
    $occupiedCount = $places->where('status', 'occupied')->count();
    $reservedCount = $places->filter(function ($p) {
        return $p->status !== 'occupied' && $p->reservations->isNotEmpty();
    })->count();
    $availableCount = $places->count() - $occupiedCount - $reservedCount;
@endphp

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h2>Gestion des places</h2>
            <p class="page-header-sub">
                <span>Parking :</span>
                <span class="parking-chip">
                    <i class="bi bi-p-square-fill"></i>
                    {{ $parking->name }}
                </span>
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.parkings.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                <span>Retour aux parkings</span>
            </a>

            <a href="{{ route('admin.places.create', $parking->id) }}"
               class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Ajouter une place</span>
            </a>
        </div>
    </div>

    {{-- Résumé rapide des statuts --}}
    <div class="mini-stats">
        <div class="mini-stat">
            <div class="mini-stat-icon blue">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </div>
            <div>
                <div class="mini-stat-value">{{ $places->count() }}</div>
                <div class="mini-stat-label">Total places</div>
            </div>
        </div>

        <div class="mini-stat">
            <div class="mini-stat-icon green">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="mini-stat-value">{{ $availableCount }}</div>
                <div class="mini-stat-label">Disponibles</div>
            </div>
        </div>

        <div class="mini-stat">
            <div class="mini-stat-icon" style="background: rgba(245, 158, 11, 0.14); color: #d97706;">
                <i class="bi bi-clock-fill"></i>
            </div>
            <div>
                <div class="mini-stat-value">{{ $reservedCount }}</div>
                <div class="mini-stat-label">Réservées</div>
            </div>
        </div>

        <div class="mini-stat">
            <div class="mini-stat-icon" style="background: rgba(239, 68, 68, 0.14); color: #ef4444;">
                <i class="bi bi-car-front-fill"></i>
            </div>
            <div>
                <div class="mini-stat-value">{{ $occupiedCount }}</div>
                <div class="mini-stat-label">Occupées</div>
            </div>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert-pro-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Messages d'erreur --}}
    @if($errors->any())
        <div class="alert-pro-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Tableau des places --}}
    <div class="panel-table">

        <div class="panel-table-header">
            <div class="panel-table-title">
                <span>Liste des places</span>
                <span class="count-pill">{{ $places->count() }}</span>
            </div>

            <div class="live-sync-pill">
                <span class="live-sync-dot"></span>
                <span>Actualisation auto (30s)</span>
            </div>
        </div>

        @if($places->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Numéro</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($places as $place)
                            <tr>
                                <td>
                                    <span class="id-badge">#{{ $place->id }}</span>
                                </td>

                                <td>
                                    <div class="place-number-cell">
                                        <span class="place-icon">
                                            <i class="bi bi-car-front"></i>
                                        </span>
                                        <span>{{ $place->place_number }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if($place->status == 'occupied')
                                        <span class="status-pill status-occupied">Occupée</span>
                                    @elseif($place->reservations->isNotEmpty())
                                        <span class="status-pill status-reserved">Réservée</span>
                                    @else
                                        <span class="status-pill status-available">Disponible</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="action-group">
                                        <a href="{{ route('admin.places.edit', $place->id) }}"
                                           class="btn-action btn-action-edit"
                                           title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Modifier</span>
                                        </a>

                                        <form action="{{ route('admin.places.destroy', $place->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette place ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-action btn-action-delete"
                                                    title="Supprimer">
                                                <i class="bi bi-trash3"></i>
                                                <span>Supprimer</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-car-front"></i>
                </div>
                <h5 class="fw-bold mb-1" style="color: var(--text-primary);">Aucune place disponible</h5>
                <p class="small mb-3">
                    Ce parking ne contient aucune place pour le moment.
                </p>
                <a href="{{ route('admin.places.create', $parking->id) }}"
                   class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-lg"></i>
                    <span>Ajouter la première place</span>
                </a>
            </div>
        @endif

    </div>

@endsection

@push('scripts')
<script>
    setTimeout(function () {
        window.location.reload();
    }, 30000);
</script>
@endpush