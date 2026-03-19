@php
    $active = $active ?? '';
@endphp

<aside class="paper-sidebar">
    <div class="paper-brand">
        <div class="paper-brand-block">
            <div class="paper-logo">IF</div>
            <div class="paper-brand-text">
                <div class="paper-brand-title">IdeFarm</div>
                <div class="paper-brand-subtitle">Painel Farmacia</div>
            </div>
        </div>
        <button type="button" class="paper-icon-btn paper-sidebar-toggle" data-sidebar-toggle aria-pressed="false" title="Ocultar sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
    </div>

    <nav class="paper-nav">
        <a href="{{ route('pharmacy.dashboard') }}" class="paper-nav-link {{ $active === 'dashboard' ? 'is-active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('pharmacy.catalog') }}" class="paper-nav-link {{ $active === 'catalog' ? 'is-active' : '' }}">
            <i class="bi bi-table"></i>
            <span>Catalogo</span>
        </a>
        <a href="{{ route('pharmacy.reservations') }}" class="paper-nav-link {{ $active === 'reservations' ? 'is-active' : '' }}">
            <i class="bi bi-bag-check"></i>
            <span>Reservas</span>
        </a>
        <a href="{{ route('pharmacy.notifications') }}" class="paper-nav-link {{ $active === 'notifications' ? 'is-active' : '' }}">
            <i class="bi bi-bell"></i>
            <span>Notificacoes</span>
        </a>
        <a href="{{ route('pharmacy.profile') }}" class="paper-nav-link {{ $active === 'profile' ? 'is-active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Editar perfil</span>
        </a>
        <a href="{{ route('pharmacy.settings') }}" class="paper-nav-link {{ $active === 'settings' ? 'is-active' : '' }}">
            <i class="bi bi-sliders"></i>
            <span>Configuracoes</span>
        </a>
    </nav>

    <div class="paper-sidebar-actions">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="paper-btn danger">
                <i class="bi bi-box-arrow-right"></i>
                <span>Terminar sessao</span>
            </button>
        </form>
    </div>
</aside>
