@extends('layouts.admin')

@section('title', 'Parkings | Smart Parking')
@section('page-title', 'Gestion des Parkings')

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

    .page-header p {
        margin: 0;
        font-size: 13.5px;
        color: var(--text-muted);
    }

    .alert-pro {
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
        margin-bottom: 22px;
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

    .parking-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .parking-thumb {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--icon-purple-bg);
        color: var(--icon-purple-fg);
        font-size: 16px;
    }

    .parking-name {
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.3;
    }

    .parking-address {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .city-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--text-secondary);
        padding: 4px 10px;
        border-radius: 8px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
    }

    .capacity-wrap {
        min-width: 135px;
    }

    .capacity-numbers {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        font-size: 12.5px;
        margin-bottom: 5px;
    }

    .capacity-numbers strong {
        color: var(--text-primary);
        font-weight: 700;
    }

    .capacity-numbers span {
        color: var(--text-muted);
        font-size: 11.5px;
    }

    .capacity-bar {
        height: 6px;
        border-radius: 999px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .capacity-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.3s ease;
    }

    .price-tag {
        font-weight: 700;
        color: var(--text-primary);
        white-space: nowrap;
    }

    .price-tag small {
        font-weight: 500;
        color: var(--text-muted);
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

    .btn-action-info:hover {
        background: var(--icon-cyan-bg);
        color: var(--icon-cyan-fg);
        border-color: transparent;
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
        padding: 48px 20px;
        text-align: center;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 36px;
        display: block;
        margin-bottom: 10px;
        opacity: 0.55;
    }
</style>
@endpush

@section('content')

    {{-- En-tête de page --}}
    <div class="page-header">
        <div>
            <h2>Liste des Parkings</h2>
            <p>Administrez vos sites de stationnement, capacités en temps réel et tarifs horaires.</p>
        </div>

        <a href="{{ route('admin.parkings.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Ajouter un parking</span>
        </a>
    </div>

    {{-- Notification de succès --}}
    @if(session('success'))
        <div class="alert-pro alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Tableau principal --}}
    <div class="panel-table">

        <div class="panel-table-header">
            <div class="panel-table-title">
                <span>Parkings enregistrés</span>
                <span class="count-pill">{{ $parkings->count() }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Parking & Adresse</th>
                        <th>Ville</th>
                        <th>Disponibilité</th>
                        <th>Tarif horaire</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($parkings as $parking)
                        @php
                            $ratio = $parking->total_places > 0
                                ? round(($parking->available_places / $parking->total_places) * 100)
                                : 0;

                            $barColor = $ratio > 30 ? '#10b981' : ($ratio > 0 ? '#f59e0b' : '#ef4444');
                        @endphp

                        <tr>
                            <td>
                                <span class="id-badge">#{{ $parking->id }}</span>
                            </td>

                            <td>
                                <div class="parking-cell">
                                    <div class="parking-thumb">
                                        <i class="bi bi-p-square-fill"></i>
                                    </div>
                                    <div>
                                        <div class="parking-name">{{ $parking->name }}</div>
                                        <div class="parking-address">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $parking->address }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="city-pill">
                                    <i class="bi bi-building"></i>
                                    {{ $parking->city }}
                                </span>
                            </td>

                            <td>
                                <div class="capacity-wrap">
                                    <div class="capacity-numbers">
                                        <strong>{{ $parking->available_places }} libres</strong>
                                        <span>/ {{ $parking->total_places }} places</span>
                                    </div>
                                    <div class="capacity-bar">
                                        <div class="capacity-fill"
                                             style="width: {{ $ratio }}%; background-color: {{ $barColor }};">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="price-tag">
                                    {{ $parking->price_per_hour }} DH <small>/ h</small>
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('admin.places.index', $parking->id) }}"
                                       class="btn-action btn-action-info"
                                       title="Voir les places">
                                        <i class="bi bi-grid-3x3-gap"></i>
                                        <span>Places</span>
                                    </a>

                                    <a href="{{ route('admin.parkings.edit', $parking->id) }}"
                                       class="btn-action btn-action-edit"
                                       title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <form action="{{ route('admin.parkings.destroy', $parking->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-action btn-action-delete"
                                                title="Supprimer"
                                                onclick="return confirm('Supprimer ce parking ?')">
                                            <i class="bi bi-trash3"></i>
                                            <span>Supprimer</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-p-circle"></i>
                                    <div class="fw-semibold mb-1">Aucun parking trouvé</div>
                                    <div class="small mb-3">Commencez par ajouter votre premier site de stationnement.</div>
                                    <a href="{{ route('admin.parkings.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i>Ajouter un parking
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($parkings, 'links') && $parkings->hasPages())
            <div class="px-4 py-3 border-top" style="border-color: var(--border-color) !important;">
                {{ $parkings->links() }}
            </div>
        @endif

    </div>

@endsection