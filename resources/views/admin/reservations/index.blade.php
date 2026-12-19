@extends('layouts.admin')

@section('title', 'Réservations | Smart Parking')
@section('page-title', 'Gestion des Réservations')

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

    .total-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 10px;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        box-shadow: var(--card-shadow);
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .total-summary-pill strong {
        color: var(--brand);
        font-weight: 800;
        font-variant-numeric: tabular-nums;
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

    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar-sm {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--icon-blue-bg);
        color: var(--icon-blue-fg);
        font-size: 14px;
    }

    .user-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .place-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 7px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        font-size: 12px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .date-cell {
        white-space: nowrap;
        font-size: 12.5px;
        color: var(--text-secondary);
        font-variant-numeric: tabular-nums;
    }

    .date-cell strong {
        color: var(--text-primary);
        font-weight: 600;
    }

    .price-tag {
        font-weight: 700;
        color: var(--text-primary);
        white-space: nowrap;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-pending {
        background: rgba(245, 158, 11, 0.14);
        color: #d97706;
        border: 1px solid rgba(245, 158, 11, 0.28);
    }

    .status-confirmed {
        background: rgba(16, 185, 129, 0.14);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.28);
    }

    .status-cancelled {
        background: rgba(239, 68, 68, 0.14);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.28);
    }

    .status-completed {
        background: var(--brand-light);
        color: var(--brand);
        border: 1px solid rgba(79, 70, 229, 0.28);
    }

    .status-form {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 215px;
    }

    .status-form .form-select-sm {
        padding: 6px 28px 6px 10px;
        font-size: 12.5px;
        border-radius: 8px;
    }

    .status-form .btn-sm {
        padding: 6px 12px;
        font-size: 12.5px;
        border-radius: 8px;
        white-space: nowrap;
    }

    .pagination-bar {
        padding: 16px 24px;
        border-top: 1px solid var(--border-color);
        background: var(--bg-surface-2);
    }

    .pagination-bar .pagination {
        margin-bottom: 0;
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

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h2>Gestion des réservations</h2>
            <p>Suivez l'ensemble des réservations, leurs créneaux et mettez à jour leur statut.</p>
        </div>

        <div class="total-summary-pill">
            <i class="bi bi-calendar2-check text-primary"></i>
            <span>Total : <strong>{{ $reservations->total() }}</strong></span>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert-pro-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert-pro-danger">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>Erreur :
            </div>
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Reservations Table --}}
    <div class="panel-table">

        <div class="panel-table-header">
            <div class="panel-table-title">
                <span>Liste des réservations</span>
                <span class="count-pill">{{ $reservations->total() }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Parking</th>
                        <th>Place</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            {{-- ID --}}
                            <td>
                                <span class="id-badge">#{{ $reservation->id }}</span>
                            </td>

                            {{-- User --}}
                            <td>
                                <div class="user-cell">
                                    <span class="user-avatar-sm">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <span class="user-name">
                                        {{ $reservation->user->name ?? 'Utilisateur supprimé' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Parking --}}
                            <td class="fw-medium">
                                {{ $reservation->parking->name ?? 'Parking supprimé' }}
                            </td>

                            {{-- Place --}}
                            <td>
                                <span class="place-pill">
                                    <i class="bi bi-car-front"></i>
                                    {{ $reservation->parkingPlace->place_number ?? '-' }}
                                </span>
                            </td>

                            {{-- Start Date --}}
                            <td class="date-cell">
                                <strong>{{ \Carbon\Carbon::parse($reservation->start_time)->format('d/m/Y') }}</strong>
                                <span class="ms-1">{{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}</span>
                            </td>

                            {{-- End Date --}}
                            <td class="date-cell">
                                <strong>{{ \Carbon\Carbon::parse($reservation->end_time)->format('d/m/Y') }}</strong>
                                <span class="ms-1">{{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}</span>
                            </td>

                            {{-- Price --}}
                            <td>
                                <span class="price-tag">
                                    {{ number_format($reservation->total_price, 2) }} DH
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($reservation->status == 'pending')
                                    <span class="status-pill status-pending">Pending</span>
                                @elseif($reservation->status == 'confirmed')
                                    <span class="status-pill status-confirmed">Confirmed</span>
                                @elseif($reservation->status == 'cancelled')
                                    <span class="status-pill status-cancelled">Cancelled</span>
                                @elseif($reservation->status == 'completed')
                                    <span class="status-pill status-completed">Completed</span>
                                @endif
                            </td>

                            {{-- Action --}}
                            <td>
                                <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}"
                                      method="POST"
                                      class="status-form">
                                    @csrf
                                    @method('PUT')

                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>
                                            Confirmed
                                        </option>
                                        <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                        <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>
                                            Completed
                                        </option>
                                    </select>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Modifier
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <h5 class="fw-bold mb-1" style="color: var(--text-primary);">
                                        Aucune réservation trouvée.
                                    </h5>
                                    <p class="small mb-0">
                                        Les réservations apparaîtront ici.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($reservations->hasPages())
            <div class="pagination-bar">
                {{ $reservations->links() }}
            </div>
        @endif

    </div>

@endsection