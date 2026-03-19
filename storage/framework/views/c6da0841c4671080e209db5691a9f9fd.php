<style>
    :root {
        --paper-bg: #f7faff;
        --paper-card: #ffffff;
        --paper-border: #d8e5f7;
        --paper-text: #102a4d;
        --paper-muted: #6c7a91;
        --paper-accent: #f2a93b;
        --paper-accent-2: #0b2e5b;
        --paper-success: #26d48c;
        --paper-shadow: 0 18px 30px rgba(11, 46, 91, 0.12);
        --sidebar-width: 260px;
        --topbar-height: 88px;
    }

    main > .pharmacy-dashboard {
        margin: -1.5rem -1rem;
    }

    @media (min-width: 1024px) {
        main > .pharmacy-dashboard {
            margin: -2.5rem -1rem;
        }
    }

    .pharmacy-dashboard {
        min-height: 100vh;
        background: var(--paper-bg);
        display: flex;
        color: var(--paper-text);
        font-family: 'Outfit', sans-serif;
    }

    .pharmacy-dashboard.sidebar-collapsed {
        --sidebar-width: 78px;
    }

    .paper-sidebar {
        width: var(--sidebar-width);
        background: #ffffff;
        border-right: 1px solid var(--paper-border);
        padding: 24px 18px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        z-index: 40;
        overflow-y: auto;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-sidebar {
        padding: 20px 10px;
    }

    .paper-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: space-between;
    }

    .paper-brand-block {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 0 0 auto;
    }

    .paper-brand-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .paper-sidebar-toggle {
        width: 36px;
        height: 36px;
        padding: 0;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .paper-logo {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--paper-accent) 0%, var(--paper-accent-2) 100%);
        color: #ffffff;
        font-weight: 800;
        display: grid;
        place-items: center;
        letter-spacing: 0.08em;
        flex-shrink: 0;
    }

    .paper-brand-title {
        font-size: 0.95rem;
        font-weight: 700;
    }

    .paper-brand-subtitle {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--paper-muted);
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-brand-title,
    .pharmacy-dashboard.sidebar-collapsed .paper-brand-subtitle {
        display: none;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-brand {
        flex-direction: column;
        gap: 8px;
        align-items: center;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-brand-block {
        justify-content: center;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-sidebar-toggle {
        width: 32px;
        height: 32px;
    }

    .paper-nav {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .paper-nav-link {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        color: var(--paper-muted);
        background: transparent;
        transition: all 180ms ease;
        font-weight: 600;
    }

    .paper-nav-link i {
        font-size: 1rem;
        color: var(--paper-accent-2);
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-nav-link {
        justify-content: center;
        padding: 10px;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-nav-link span {
        display: none;
    }

    .paper-nav-link:hover {
        color: var(--paper-accent-2);
        background: rgba(11, 46, 91, 0.06);
    }

    .paper-nav-link.is-active {
        background: rgba(11, 46, 91, 0.1);
        color: var(--paper-accent-2);
        box-shadow: var(--paper-shadow);
    }

    .paper-sidebar-actions {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-sidebar-actions .paper-btn {
        justify-content: center;
        padding: 10px;
        font-size: 0;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-sidebar-actions .paper-btn i {
        font-size: 1rem;
    }

    .pharmacy-dashboard.sidebar-collapsed .paper-sidebar-actions .paper-btn span {
        display: none;
    }

    .paper-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--paper-border);
        background: #ffffff;
        color: var(--paper-accent-2);
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 180ms ease;
    }

    .paper-btn:hover {
        border-color: var(--paper-accent-2);
        color: var(--paper-accent-2);
        box-shadow: var(--paper-shadow);
    }

    .paper-btn.primary {
        background: var(--paper-accent-2);
        color: #ffffff;
        border-color: transparent;
    }

    .paper-btn.primary:hover {
        background: #133a6c;
        color: #ffffff;
    }

    .paper-btn.danger {
        border-color: #ef4444;
        color: #dc2626;
    }

    .paper-btn.danger:hover {
        background: #ef4444;
        color: #ffffff;
    }

    .paper-icon-btn {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        border: 1px solid var(--paper-border);
        background: #ffffff;
        color: var(--paper-accent-2);
        transition: all 180ms ease;
        position: relative;
    }

    .paper-icon-btn:hover {
        border-color: var(--paper-accent-2);
        color: var(--paper-accent-2);
        box-shadow: var(--paper-shadow);
    }

    .paper-dropdown {
        position: relative;
    }

    .paper-dropdown-menu {
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        width: 280px;
        background: #ffffff;
        border: 1px solid var(--paper-border);
        border-radius: 14px;
        box-shadow: var(--paper-shadow);
        padding: 10px;
        display: none;
        z-index: 60;
    }

    .paper-dropdown.is-open .paper-dropdown-menu {
        display: block;
    }

    .paper-dropdown-item {
        padding: 10px;
        border-radius: 10px;
        transition: background 150ms ease;
    }

    .paper-dropdown-item:hover {
        background: rgba(11, 46, 91, 0.06);
    }

    .paper-dropdown-title {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--paper-accent-2);
        margin-bottom: 6px;
    }

    .paper-dropdown-meta {
        font-size: 0.7rem;
        color: var(--paper-muted);
    }

    .paper-dropdown-footer {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 8px;
        font-size: 0.75rem;
    }

    .paper-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 18px;
        height: 18px;
        border-radius: 999px;
        background: var(--paper-accent);
        color: #1f1305;
        font-size: 0.65rem;
        font-weight: 700;
        display: grid;
        place-items: center;
        padding: 0 4px;
    }

    .paper-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--paper-accent-2);
        color: #ffffff;
        font-weight: 700;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 2px solid rgba(11, 46, 91, 0.12);
    }

    .paper-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .paper-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        margin-left: var(--sidebar-width);
    }

    .paper-topbar {
        background: #ffffff;
        border-bottom: 1px solid var(--paper-border);
        padding: 18px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        position: fixed;
        top: 0;
        left: var(--sidebar-width);
        right: 0;
        height: var(--topbar-height);
        z-index: 35;
    }

    .paper-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--paper-accent-2);
    }

    .paper-subtitle {
        font-size: 0.9rem;
        color: var(--paper-muted);
    }

    .paper-topbar-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        row-gap: 10px;
        flex-wrap: wrap;
    }

    .paper-search {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid var(--paper-border);
        min-width: 240px;
        height: 44px;
    }

    .paper-search input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 0.9rem;
        background: transparent;
        color: var(--paper-text);
    }

    body.theme-dark .pharmacy-dashboard,
    body.theme-dark .pharmacy-shell {
        --paper-bg: #0b1220;
        --paper-card: #0f172a;
        --paper-border: #1f2937;
        --paper-text: #e2e8f0;
        --paper-muted: #94a3b8;
        --paper-accent: #f2a93b;
        --paper-accent-2: #93c5fd;
        --paper-shadow: 0 18px 30px rgba(2, 6, 23, 0.45);
    }

    body.theme-dark .paper-sidebar,
    body.theme-dark .paper-topbar,
    body.theme-dark .paper-search,
    body.theme-dark .paper-icon-btn,
    body.theme-dark .paper-dropdown-menu,
    body.theme-dark .paper-stat {
        background: var(--paper-card);
        border-color: var(--paper-border);
        color: var(--paper-text);
    }

    body.theme-dark .paper-sidebar a,
    body.theme-dark .paper-topbar a,
    body.theme-dark .paper-dropdown-item {
        color: var(--paper-text);
    }

    body.theme-dark .paper-dropdown-item:hover {
        background: rgba(148, 163, 184, 0.12);
    }

    body.theme-dark .paper-dropdown-meta,
    body.theme-dark .paper-subtitle {
        color: var(--paper-muted);
    }

    body.theme-dark .paper-search input::placeholder {
        color: var(--paper-muted);
    }

    body.theme-dark .paper-sidebar-toggle,
    body.theme-dark .paper-icon-btn:hover {
        border-color: var(--paper-border);
    }

    body.theme-dark .paper-btn {
        background: #0b1324;
        color: var(--paper-text);
        border-color: var(--paper-border);
    }

    body.theme-dark .paper-btn:hover {
        border-color: #475569;
        color: var(--paper-text);
        box-shadow: var(--paper-shadow);
    }

    body.theme-dark .paper-brand-title {
        color: var(--paper-text);
    }

    body.theme-dark .paper-nav-link:hover {
        background: rgba(148, 163, 184, 0.12);
        color: var(--paper-text);
    }

    body.theme-dark .paper-nav-link.is-active {
        background: rgba(148, 163, 184, 0.18);
        color: var(--paper-text);
    }

    body.theme-dark .pharm-expiring-row {
        background: rgba(245, 158, 11, 0.14);
    }

    body.theme-dark .pharm-expiring-row:hover {
        background: rgba(245, 158, 11, 0.22);
    }

    .paper-content {
        padding: calc(var(--topbar-height) + 28px) 28px 28px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .paper-card {
        background: var(--paper-card);
        border: 1px solid var(--paper-border);
        border-radius: 18px;
        box-shadow: var(--paper-shadow);
    }

    .paper-highlight {
        background: rgba(242, 169, 59, 0.18);
        outline: 2px solid var(--paper-accent);
        box-shadow: 0 0 0 6px rgba(242, 169, 59, 0.2);
        position: relative;
        animation: paper-highlight-pulse 1.6s ease-in-out infinite;
    }

    @keyframes paper-highlight-pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(242, 169, 59, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(242, 169, 59, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(242, 169, 59, 0);
        }
    }

    .paper-alert {
        border-left: 4px solid var(--paper-accent);
    }

    .paper-hero {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }

    .paper-hero h2 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--paper-accent-2);
    }

    .paper-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
    }

    .paper-stat {
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid var(--paper-border);
        box-shadow: var(--paper-shadow);
    }

    .paper-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        color: #ffffff;
        font-size: 1.05rem;
    }

    .paper-stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--paper-muted);
    }

    .paper-stat-value {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--paper-accent-2);
    }

    .paper-pane {
        padding: 24px;
    }

    .paper-section-title {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 14px;
        color: var(--paper-accent-2);
    }

    .paper-profile-grid {
        display: grid;
        grid-template-columns: minmax(240px, 320px) minmax(0, 1fr);
        gap: 20px;
    }

    .paper-profile-card {
        overflow: hidden;
    }

    .paper-profile-cover {
        height: 120px;
        background: linear-gradient(135deg, rgba(11, 46, 91, 0.85), rgba(242, 169, 59, 0.85));
    }

    .paper-profile-body {
        padding: 20px;
        text-align: center;
    }

    .paper-profile-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        margin: -68px auto 12px;
        background: var(--paper-accent-2);
        color: #ffffff;
        display: grid;
        place-items: center;
        font-size: 2rem;
        font-weight: 700;
        overflow: hidden;
    }

    .paper-profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .paper-form-card {
        padding: 24px;
    }

    .paper-form-card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--paper-accent-2);
        margin-bottom: 16px;
        text-align: center;
    }

    @media (max-width: 1024px) {
        .pharmacy-dashboard {
            flex-direction: column;
        }

        .paper-sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }

        .paper-main {
            margin-left: 0;
        }

        .paper-topbar {
            position: sticky;
            left: 0;
            padding: 16px 20px;
            flex-wrap: wrap;
        }

        .paper-content {
            padding: 24px;
        }

        .paper-topbar-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .paper-profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pharmacy/partials/paper-styles.blade.php ENDPATH**/ ?>