@extends('layouts.admin')

@section('title', 'Dashboard | Smart Parking')
@section('page-title', 'Tableau de bord')

@push('styles')
<style>
    .welcome-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(99, 102, 241, 0.25);
        color: #c7d2fe;
        border: 1px solid rgba(129, 140, 248, 0.35);
    }

    .welcome-sync {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .welcome-sync-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-label-top {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-muted);
    }

    .amber {
        background: rgba(245, 158, 11, 0.14);
        color: #d97706;
    }

    .stat-sub {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-top: 18px;
    }

    .quick-action-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border-radius: 12px;
        background: var(--bg-surface-2);
        border: 1px solid var(--border-color);
        text-decoration: none;
        color: var(--text-primary);
        transition: all 0.18s ease;
    }

    .quick-action-item:hover {
        border-color: var(--brand);
        background: var(--brand-light);
        transform: translateY(-2px);
    }

    .quick-action-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        font-size: 18px;
    }

    .quick-action-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.25;
    }

    .quick-action-desc {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }
</style>
@endpush

@section('content')

    {{-- Bannière d'accueil --}}
    <div class="welcome">
        <div class="welcome-meta">
            <span class="welcome-badge">
                <i class="bi bi-shield-check"></i>
                Administration
            </span>
            <span class="welcome-sync">
                <span class="welcome-sync-dot"></span>
                Actualisation auto (30s)
            </span>
        </div>

        <h2>Admin Dashboard</h2>
        <p>
            Bienvenue dans votre espace d'administration. Supervisez en temps réel vos parkings,
            places disponibles, réservations et utilisateurs.
        </p>

        <div class="welcome-icon">
            <i class="bi bi-speedometer2"></i>
        </div>
    </div>

    {{-- Cartes de statistiques --}}
    <div class="kpi-grid">

        {{-- Total Parkings --}}
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label-top">Total Parkings</span>
                <div class="stat-icon blue">
                    <i class="bi bi-p-square-fill"></i>
                </div>
            </div>
            <h3>{{ $parkings }}</h3>
            <p class="stat-sub">Parkings enregistrés</p>
        </div>

        {{-- Total Reservations --}}
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label-top">Total Réservations</span>
                <div class="stat-icon purple">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
            <h3>{{ $reservation }}</h3>
            <p class="stat-sub">Réservations enregistrées</p>
        </div>

        {{-- Total Users --}}
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label-top">Total Utilisateurs</span>
                <div class="stat-icon cyan">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <h3>{{ $users }}</h3>
            <p class="stat-sub">Utilisateurs inscrits</p>
        </div>

        {{-- Available Places --}}
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label-top">Places disponibles</span>
                <div class="stat-icon green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            <h3>{{ $availablePlaces }}</h3>
            <p class="stat-sub">Places libres</p>
        </div>

        {{-- Reserved Places --}}
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label-top">Places réservées</span>
                <div class="stat-icon amber">
                    <i class="bi bi-clock-fill"></i>
                </div>
            </div>
            <h3>{{ $reservedPlaces }}</h3>
            <p class="stat-sub">Places actuellement réservées</p>
        </div>

    </div>

    {{-- Gestion du système / Actions rapides --}}
    <div class="panel">
        <div class="panel-title">
            <span>Gestion du système</span>
            <a href="{{ route('admin.parkings.index') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-p-square"></i>
                <span>Gérer les Parkings</span>
            </a>
        </div>

        <p class="mb-0" style="color: var(--text-muted); font-size: 13.5px;">
            Gérez les parkings, leurs places et suivez l'activité de la plateforme depuis votre espace administrateur.
        </p>

        <div class="quick-actions-grid">
            <a href="{{ route('admin.parkings.index') }}" class="quick-action-item">
                <div class="quick-action-icon blue">
                    <i class="bi bi-p-square"></i>
                </div>
                <div>
                    <div class="quick-action-title">Parkings</div>
                    <div class="quick-action-desc">Consulter et modifier les sites</div>
                </div>
            </a>

            <a href="{{ route('admin.parkings.create') }}" class="quick-action-item">
                <div class="quick-action-icon purple">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <div class="quick-action-title">Ajouter un parking</div>
                    <div class="quick-action-desc">Créer un nouveau site</div>
                </div>
            </a>

            <a href="{{ route('admin.reservations.index') }}" class="quick-action-item">
                <div class="quick-action-icon green">
                    <i class="bi bi-calendar2-check"></i>
                </div>
                <div>
                    <div class="quick-action-title">Réservations</div>
                    <div class="quick-action-desc">Valider ou annuler les statuts</div>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="quick-action-item">
                <div class="quick-action-icon cyan">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="quick-action-title">Utilisateurs</div>
                    <div class="quick-action-desc">Gérer les comptes inscrits</div>
                </div>
            </a>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    setTimeout(function () {
        window.location.reload();
    }, 30000);
</script>
@endpush