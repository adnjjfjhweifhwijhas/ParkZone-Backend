@extends('layouts.admin')

@section('title', 'Utilisateurs | Smart Parking')
@section('page-title', 'Gestion des Utilisateurs')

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
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 12px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.25);
        font-size: 13.5px;
        font-weight: 500;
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

    .table-toolbar {
        padding: 16px 24px;
        background: var(--bg-surface-2);
        border-bottom: 1px solid var(--border-color);
    }

    .search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 240px;
    }

    .search-input-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 14px;
        pointer-events: none;
    }

    .search-input-wrap .form-control {
        padding-left: 38px;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        transition: all 0.15s ease;
    }

    .btn-reset:hover {
        background: var(--bg-surface-2);
        color: var(--text-primary);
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
        gap: 11px;
    }

    .user-initials {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--brand-light);
        color: var(--brand);
        font-size: 13.5px;
        font-weight: 700;
    }

    .user-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .email-cell {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--text-secondary);
        font-size: 13px;
    }

    .email-cell i {
        color: var(--text-muted);
        font-size: 13px;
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

    .btn-action-delete {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface-2);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-action-delete:hover {
        background: rgba(239, 68, 68, 0.14);
        color: #ef4444;
        border-color: transparent;
        transform: translateY(-1px);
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
            <h2>Gestion des utilisateurs</h2>
            <p>Consultez les comptes inscrits et gérez les accès de la plateforme.</p>
        </div>

        <div class="total-summary-pill">
            <i class="bi bi-people-fill text-primary"></i>
            <span>Total : <strong>{{ $users->total() }}</strong></span>
        </div>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="alert-pro-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Error --}}
    @if(session('error'))
        <div class="alert-pro-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Panel Table --}}
    <div class="panel-table">

        <div class="panel-table-header">
            <div class="panel-table-title">
                <span>Utilisateurs inscrits</span>
                <span class="count-pill">{{ $users->total() }}</span>
            </div>

            <div class="live-sync-pill">
                <span class="live-sync-dot"></span>
                <span>Actualisation auto (30s)</span>
            </div>
        </div>

        {{-- Barre de recherche --}}
        <div class="table-toolbar">
            <form method="GET" action="{{ route('admin.users.index') }}" class="search-form">
                <div class="search-input-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Rechercher par nom ou email..."
                           value="{{ request('search') }}">
                </div>

                <button class="btn btn-primary d-inline-flex align-items-center gap-2" type="submit">
                    <i class="bi bi-search"></i>
                    <span>Rechercher</span>
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn-reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Réinitialiser</span>
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date d'inscription</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $user->id }}</span>
                            </td>

                            <td>
                                <div class="user-cell">
                                    <span class="user-initials">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <span class="user-name">{{ $user->name }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="email-cell">
                                    <i class="bi bi-envelope"></i>
                                    {{ $user->email }}
                                </span>
                            </td>

                            <td class="date-cell">
                                @if($user->created_at)
                                    <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                                    <span class="ms-1">{{ $user->created_at->format('H:i') }}</span>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="text-end">
                                <form method="POST"
                                      action="{{ route('admin.users.destroy', $user->id) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action-delete">
                                        <i class="bi bi-trash3"></i>
                                        <span>Supprimer</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <h5 class="fw-bold mb-1" style="color: var(--text-primary);">
                                        Aucun utilisateur trouvé.
                                    </h5>
                                    <p class="small mb-0">
                                        Essayez de modifier ou réinitialiser votre recherche.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="pagination-bar">
                {{ $users->withQueryString()->links() }}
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