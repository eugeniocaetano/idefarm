<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'IdeFarm'); ?></title>
    <?php
        $faviconIcoUrl = asset('favicon.ico') . '?v=' . (@filemtime(public_path('favicon.ico')) ?: time());
        $faviconPngUrl = asset('imagens/ideLogo.png') . '?v=' . (@filemtime(public_path('imagens/ideLogo.png')) ?: time());
    ?>
    <link rel="shortcut icon" href="<?php echo e($faviconIcoUrl); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo e($faviconIcoUrl); ?>">
    <link rel="icon" type="image/png" href="<?php echo e($faviconPngUrl); ?>">
    <link rel="apple-touch-icon" href="<?php echo e($faviconPngUrl); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-gold: #D9A441;
            --brand-blue: #1D4E89;
            --brand-blue-dark: #0B2E5B;
            --page-bg: #f7faff;
            --page-fg: #102a4d;
            --card-bg: #ffffff;
            --card-border: #dce8f8;
        }

        * {
            font-family: "Outfit", sans-serif;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        html {
            background: var(--page-bg);
        }

        body {
            font-family: "Outfit", sans-serif;
            background: var(--page-bg);
            color: var(--page-fg);
            min-height: 100vh;
        }

        body.theme-dark {
            --page-bg: #0b1220;
            --page-fg: #e2e8f0;
            --card-bg: #111827;
            --card-border: #334155;
        }

        .card-pro {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            box-shadow: 0 8px 26px rgba(13, 47, 91, 0.08);
        }

        .metric-box {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 14px;
        }

        .painel-dashboard {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .painel-hero {
            border-radius: 1rem;
            background: linear-gradient(90deg, var(--brand-blue-dark) 0%, var(--brand-blue) 58%, var(--brand-gold) 100%);
            padding: 1.25rem 1.5rem;
            color: #fff;
            box-shadow: 0 10px 24px rgba(13, 47, 91, 0.18);
        }

        .painel-hero-kicker {
            font-size: 11px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.82);
        }

        .painel-hero-title {
            margin-top: 6px;
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.2;
            color: #fff;
        }

        .painel-hero-subtitle {
            margin-top: 4px;
            font-size: .92rem;
            color: rgba(255, 255, 255, 0.87);
        }

        .painel-card {
            border-radius: 1rem;
            border: 1px solid var(--card-border);
            background: var(--card-bg);
            box-shadow: 0 8px 20px rgba(13, 47, 91, 0.08);
        }

        .painel-info-box {
            border-radius: .75rem;
            border: 1px solid var(--card-border);
            background: color-mix(in oklab, var(--card-bg) 85%, #1e293b 15%);
            padding: .75rem;
        }

        a[class*="bg-ideBlue"],
        a[class*="bg-ideBlueDark"],
        button[class*="bg-ideBlue"],
        button[class*="bg-ideBlueDark"] {
            background-color: var(--brand-blue) !important;
            color: #fff !important;
            transition: all 200ms ease;
        }

        a[class*="bg-ideBlue"]:hover,
        a[class*="bg-ideBlueDark"]:hover,
        button[class*="bg-ideBlue"]:hover,
        button[class*="bg-ideBlueDark"]:hover {
            background-color: var(--brand-gold) !important;
            color: #fff !important;
        }

        body.theme-dark .site-header {
            background: rgba(15, 23, 42, 0.95) !important;
            border-color: #1f2937 !important;
        }

        body.navbar-open {
            overflow: hidden;
        }

        .site-header {
            margin-top: 0;
            background: #ffffff !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        .site-header + *,
        .site-header + #mobileSidebarContainer + * {
            margin-top: 0 !important;
        }

        body.theme-dark #navbarProfileMenu,
        body.theme-dark #navbarNotificationsMenu {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        body.theme-dark .text-ideBlueDark,
        body.theme-dark .text-gray-900,
        body.theme-dark .text-gray-800,
        body.theme-dark .text-gray-700 {
            color: #e2e8f0 !important;
        }

        body.theme-dark .text-gray-600,
        body.theme-dark .text-gray-500,
        body.theme-dark .text-gray-400 {
            color: #cbd5e1 !important;
        }

        body.theme-dark .text-white\/80,
        body.theme-dark .text-white\/70 {
            color: #e2e8f0 !important;
        }

        body.theme-dark .bg-white,
        body.theme-dark .bg-white\/95 {
            background-color: #0f172a !important;
        }

        body.theme-dark .bg-gray-50,
        body.theme-dark .bg-gray-100,
        body.theme-dark [class*="bg-blue-50"],
        body.theme-dark [class*="bg-yellow-100"] {
            background-color: #111827 !important;
        }

        body.theme-dark .border-gray-100,
        body.theme-dark .border-gray-200,
        body.theme-dark .border-gray-300,
        body.theme-dark .border-\[\#d8e5f7\] {
            border-color: #334155 !important;
        }

        body.theme-dark .hover\:bg-gray-50:hover,
        body.theme-dark .hover\:bg-red-50:hover {
            background-color: #1f2937 !important;
        }

        body.theme-dark .hover\:text-ideBlue:hover,
        body.theme-dark .hover\:text-white:hover {
            color: #f8fafc !important;
        }

        body.theme-dark table thead {
            background-color: #0b1324 !important;
        }

        body.theme-dark table tbody tr:hover {
            background-color: #1f2937 !important;
        }

        body.theme-dark input,
        body.theme-dark select,
        body.theme-dark textarea {
            background-color: #0b1324 !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }

        body.theme-dark input::placeholder,
        body.theme-dark textarea::placeholder {
            color: #94a3b8 !important;
        }

        .bg-main-green {
            background-color: #F2A93B;
        }

        .text-main-green {
            color: #F2A93B;
        }

        .header-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding-bottom: 4px;
            color: #0F2F6B;
            font-weight: 600;
            transition: color 200ms ease;
        }

        .header-nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            border-radius: 999px;
            background: transparent;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 200ms ease, background 200ms ease;
        }

        .header-nav-link:hover {
            color: #F2A93B;
        }

        .header-nav-link-active {
            color: #F2A93B !important;
        }

        .header-nav-link-active::after {
            background: #0F2F6B;
            transform: scaleX(1);
        }

        .help-menu {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            min-width: 240px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.12);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
            padding: 10px;
            z-index: 60;
        }

        .help-menu-link {
            display: block;
            padding: 10px 12px;
            border-radius: 12px;
            font-weight: 600;
            color: #0F2F6B;
            transition: background 180ms ease, color 180ms ease;
        }

        .help-menu-link:hover {
            background: #F2A93B;
            color: #0b2e5b;
        }

        body.theme-dark .help-menu {
            background: #0f172a;
            border-color: #334155;
        }

        body.theme-dark .help-menu-link {
            color: #e2e8f0;
        }

        body.theme-dark .help-menu-link:hover {
            background: #1f2937;
            color: #f8fafc;
        }

        .mobile-nav-overlay {
            opacity: 0;
            visibility: hidden;
            transition: opacity 220ms ease, visibility 220ms ease;
        }

        .mobile-nav-overlay.is-open {
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav-drawer {
            transform: translateX(100%);
            transition: transform 260ms ease;
        }

        .mobile-nav-drawer.is-open {
            transform: translateX(0);
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 1rem;
            padding: 0.95rem 1rem;
            color: #0F2F6B;
            font-weight: 700;
            transition: background 180ms ease, color 180ms ease;
        }

        .mobile-nav-link:hover,
        .mobile-nav-link-active {
            background: #F2A93B;
            color: #0b2e5b;
        }

        .mobile-nav-submenu {
            display: grid;
            gap: 0.55rem;
            margin-top: 1rem;
            padding-left: 0.85rem;
            border-left: 2px solid rgba(15, 47, 107, 0.12);
        }

        .mobile-nav-submenu-link {
            display: block;
            border-radius: 0.85rem;
            padding: 0.8rem 0.95rem;
            color: #35507d;
            font-size: 0.95rem;
            font-weight: 600;
            transition: background 180ms ease, color 180ms ease;
        }

        .mobile-nav-submenu-link:hover,
        .mobile-nav-submenu-link-active {
            background: rgba(242, 169, 59, 0.16);
            color: #0b2e5b;
        }

        body.theme-dark .mobile-nav-drawer {
            background: #0f172a;
            border-color: #334155;
            color: #e2e8f0;
        }

        body.theme-dark .mobile-nav-link {
            color: #e2e8f0;
        }

        body.theme-dark .mobile-nav-link:hover,
        body.theme-dark .mobile-nav-link-active {
            background: #1f2937;
            color: #f8fafc;
        }

        body.theme-dark .mobile-nav-submenu {
            border-left-color: rgba(148, 163, 184, 0.35);
        }

        body.theme-dark .mobile-nav-submenu-link {
            color: #cbd5e1;
        }

        body.theme-dark .mobile-nav-submenu-link:hover,
        body.theme-dark .mobile-nav-submenu-link-active {
            background: #1e293b;
            color: #f8fafc;
        }

        .navbar-avatar {
            width: 42px;
            height: 42px;
            border-radius: 999px;
            overflow: hidden;
            display: grid;
            place-items: center;
            background: #0F2F6B;
            color: #F2A93B;
            font-weight: 800;
            border: 2px solid rgba(15, 47, 107, 0.15);
        }

        .navbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .navbar-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 12px);
            min-width: 230px;
            padding: 10px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.12);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
            z-index: 60;
        }

        .navbar-menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            color: #0F2F6B;
            font-weight: 600;
            transition: background 180ms ease, color 180ms ease;
        }

        .navbar-menu-link:hover {
            background: #F2A93B;
            color: #0b2e5b;
        }

        .navbar-menu-link-danger {
            color: #dc2626 !important;
        }

        .navbar-menu-link-danger:hover {
            background: #fee2e2 !important;
            color: #b91c1c !important;
        }

        body.theme-dark .navbar-menu {
            background: #0f172a;
            border-color: #334155;
            color: #e2e8f0;
        }

        body.theme-dark .navbar-menu-link {
            color: #e2e8f0;
        }

        body.theme-dark .navbar-menu-link:hover {
            background: #1f2937;
            color: #f8fafc;
        }

        body.theme-dark .navbar-menu-link-danger:hover {
            background: rgba(127, 29, 29, 0.45) !important;
            color: #fecaca !important;
        }

        @keyframes ideReloadSpin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>


<body class="<?php echo e(auth()->check() && (bool) auth()->user()->dark_mode ? 'theme-dark' : ''); ?>">
    <div id="pageReloadOverlay"
        style="position:fixed;inset:0;z-index:100000;display:none;align-items:center;justify-content:center;background:rgba(255,255,255,.72);backdrop-filter:blur(2px);">
        <div style="display:flex;align-items:center;gap:10px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;box-shadow:0 12px 28px rgba(15,23,42,.18);max-width:min(92vw,460px);">
            <span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:999px;background:#dbeafe;color:#1d4ed8;">
                <i class="bi bi-arrow-repeat" style="animation:ideReloadSpin .9s linear infinite;"></i>
            </span>
            <p id="pageReloadOverlayText" style="margin:0;color:#1f2937;font-size:14px;font-weight:600;">A processar...</p>
        </div>
    </div>

    <?php
    $hideLayoutChrome = trim($__env->yieldContent('hide_layout_chrome')) === '1';
    $hideFooter = trim($__env->yieldContent('hide_footer')) === '1';
    $basicFooter = trim($__env->yieldContent('basic_footer')) === '1';
    $hideGuestLoginButton = trim($__env->yieldContent('hide_guest_login_button')) === '1';
    $fullWidthLayout = trim($__env->yieldContent('full_width')) === '1';
    $publicNavLinks = [
        [
            'label' => 'Inicial',
            'href' => route('index'),
            'active' => request()->routeIs('index') || request()->routeIs('home'),
        ],
        [
            'label' => 'Sobre',
            'href' => route('about'),
            'active' => request()->routeIs('about'),
        ],
    ];
    $publicHelpLinks = [
        [
            'label' => 'Termos',
            'href' => route('terms'),
            'active' => request()->routeIs('terms'),
        ],
        [
            'label' => 'Privacidade',
            'href' => route('privacy'),
            'active' => request()->routeIs('privacy'),
        ],
        [
            'label' => 'Perguntas frequentes (FAQ)',
            'href' => route('help.faq'),
            'active' => request()->routeIs('help.faq'),
        ],
        [
            'label' => 'Rastreamento da reserva',
            'href' => route('help.tracking'),
            'active' => request()->routeIs('help.tracking'),
        ],
        [
            'label' => 'Segurança e privacidade',
            'href' => route('help.security'),
            'active' => request()->routeIs('help.security'),
        ],
    ];
    $helpMenuActive = collect($publicHelpLinks)->contains(fn ($link) => $link['active']);
    $user = auth()->user();
    $isPatient = auth()->check() && in_array((string) ($user->role ?? ''), ['patient', 'paciente'], true);
    $avatarUrl = !empty($user?->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url($user->avatar_path)
        : null;
    $userInitial = function_exists('mb_substr')
        ? strtoupper(mb_substr((string) ($user?->name ?? 'P'), 0, 1, 'UTF-8'))
        : strtoupper(substr((string) ($user?->name ?? 'P'), 0, 1));
    $searchQuery = trim((string) request('q', ''));
    ?>

    <?php if(! $hideLayoutChrome): ?>
    <header class="site-header sticky top-0 z-50 flex items-center justify-between gap-4 border-b border-[#e5effa] bg-white/95 px-4 py-3 text-[#0F2F6B] shadow-[0_8px_30px_rgba(15,47,107,0.06)] backdrop-blur sm:px-6 lg:px-8 xl:px-10">
        <a href="<?php echo e(route('home')); ?>" class="flex min-w-0 items-center gap-3 group sm:gap-4">
            <img src="<?php echo e(asset('imagens/ideLogo.png')); ?>"
                alt="IdeFarm Logo"
                class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 sm:h-14 lg:h-16">

            <div class="flex min-w-0 flex-col justify-center">
                <span class="text-2xl font-black tracking-tight leading-none sm:text-3xl lg:text-4xl">
                    <span class="text-[#F2A93B]">iDe</span><span class="text-[#0F2F6B]">FaRm</span>
                </span>
                <span class="ml-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#0F2F6B]/60 sm:text-xs">
                    Moçambique
                </span>
            </div>
        </a>

        <div class="hidden items-center gap-8 font-medium md:flex">
            <?php $__currentLoopData = $publicNavLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($navLink['href']); ?>" class="header-nav-link <?php echo e($navLink['active'] ? 'header-nav-link-active' : ''); ?>"><?php echo e($navLink['label']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="relative">
                <button type="button"
                    id="helpMenuToggle"
                    class="header-nav-link <?php echo e($helpMenuActive ? 'header-nav-link-active' : ''); ?>"
                    aria-expanded="false"
                    aria-haspopup="true">
                    Ajuda <i class="bi bi-chevron-down text-xs"></i>
                </button>
                <div id="helpMenu" class="help-menu hidden" role="menu" aria-labelledby="helpMenuToggle">
                    <?php $__currentLoopData = $publicHelpLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helpLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($helpLink['href']); ?>" class="help-menu-link" role="menuitem"><?php echo e($helpLink['label']); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 sm:gap-4">
            <form action="<?php echo e(route('public.search')); ?>" method="GET" class="hidden h-11 items-center overflow-hidden rounded-full border bg-white p-0 shadow-2xl lg:flex">
                <input
                    type="text"
                    name="q"
                    value="<?php echo e($searchQuery); ?>"
                    placeholder="Pesquise..."
                    class="w-48 px-3 py-3 text-sm text-gray-800 focus:outline-none"
                    required>

                <button
                    type="submit"
                    class="flex items-center justify-center gap-2 rounded-full bg-ideBlueDark px-6 py-3 font-bold text-white transition hover:bg-blue-700">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <div class="hidden items-center gap-3 md:flex">
                <?php if(auth()->guard()->guest()): ?>
                <?php if(! $hideGuestLoginButton): ?>
                <a href="<?php echo e(route('login')); ?>" class="rounded-full bg-[#0F2F6B] px-4 py-2 font-semibold text-white transition hover:bg-[#F2A93B]">
                    Entrar
                </a>
                <?php endif; ?>
                <?php else: ?>
                <?php if($isPatient): ?>
                <div class="relative">
                    <button type="button" id="navbarProfileMenuToggle" class="flex items-center gap-2 rounded-full border border-[#0F2F6B]/10 bg-white/80 px-2 py-1.5 text-sm font-bold text-[#0F2F6B] transition hover:bg-white">
                        <span class="navbar-avatar">
                            <?php if($avatarUrl): ?>
                            <img src="<?php echo e($avatarUrl); ?>" alt="Avatar de <?php echo e($user->name); ?>">
                            <?php else: ?>
                            <?php echo e($userInitial); ?>

                            <?php endif; ?>
                        </span>
                        <span class="hidden max-w-[120px] truncate lg:inline"><?php echo e($user->name); ?></span>
                        <i class="bi bi-chevron-down text-xs"></i>
                    </button>
                    <div id="navbarProfileMenu" class="navbar-menu hidden">
                        <a href="<?php echo e(route('patient.dashboard')); ?>" class="navbar-menu-link">
                            <i class="bi bi-speedometer2"></i> Painel do paciente
                        </a>
                        <a href="<?php echo e(route('patient.cart.show')); ?>" class="navbar-menu-link">
                            <i class="bi bi-basket3"></i> Ver carrinho
                        </a>

                        <a href="<?php echo e(route('patient.profile')); ?>" class="navbar-menu-link">
                            <i class="bi bi-person-circle"></i> Meu perfil
                        </a>
                        <a href="<?php echo e(route('patient.settings')); ?>" class="navbar-menu-link">
                            <i class="bi bi-gear"></i> Configurações
                        </a>

                        <div class="my-2 border-t border-gray-100"></div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="navbar-menu-link navbar-menu-link-danger w-full text-left">
                                <i class="bi bi-box-arrow-right"></i> Terminar sessão
                            </button>
                        </form>
                    </div>
                </div>
                <?php else: ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="rounded-full border border-[#0F2F6B]/30 px-4 py-2 font-semibold text-[#0F2F6B] transition hover:bg-[#0F2F6B] hover:text-white">
                        Terminar sessao
                    </button>
                </form>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <button
                type="button"
                id="mobileSidebarToggle"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#0F2F6B]/15 bg-white text-xl text-[#0F2F6B] shadow-sm transition hover:bg-[#F8FBFF] md:hidden"
                aria-label="Abrir menu de navegação"
                aria-controls="mobileSidebarContainer"
                aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </header>

    <div id="mobileSidebarContainer" class="mobile-nav-overlay fixed inset-0 z-[80] hidden md:hidden" aria-hidden="true">
        <button type="button" id="mobileSidebarBackdrop" class="absolute inset-0 bg-[#08152b]/55 backdrop-blur-[2px]" aria-label="Fechar menu lateral"></button>

        <aside id="mobileSidebarPanel" class="mobile-nav-drawer absolute right-0 top-0 flex h-full w-[min(88vw,360px)] flex-col border-l border-[#d8e5f7] bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#e5effa] px-5 py-4">
                <div class="flex items-center gap-3">
                    <img src="<?php echo e(asset('imagens/ideLogo.png')); ?>" alt="IdeFarm Logo" class="h-11 w-auto object-contain">
                    <div>
                        <p id="mobileSidebarTitle" class="text-lg font-black leading-none text-[#0F2F6B]">
                            <span class="text-[#F2A93B]">iDe</span><span class="text-[#0F2F6B]">FaRm</span>
                        </p>
                        <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0F2F6B]/55">Menu</p>
                    </div>
                </div>

                <button type="button" id="mobileSidebarClose" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#0F2F6B]/10 text-lg text-[#0F2F6B] transition hover:bg-[#F8FBFF]" aria-label="Fechar menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-5 py-5">
                <form action="<?php echo e(route('public.search')); ?>" method="GET" class="mb-5">
                    <label for="mobileNavbarSearch" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.18em] text-[#0F2F6B]/60">
                        Pesquisa rápida
                    </label>
                    <div class="flex items-center gap-2 rounded-2xl border border-[#d8e5f7] bg-[#f8fbff] p-2">
                        <i class="bi bi-search ml-2 text-[#0F2F6B]/60"></i>
                        <input
                            id="mobileNavbarSearch"
                            type="text"
                            name="q"
                            value="<?php echo e($searchQuery); ?>"
                            placeholder="Pesquisar medicamento..."
                            class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2 text-sm text-[#0F2F6B] outline-none"
                            required>
                        <button type="submit" class="rounded-xl bg-[#0F2F6B] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#F2A93B] hover:text-[#0F2F6B]">
                            Buscar
                        </button>
                    </div>
                </form>

                <nav class="grid gap-2">
                    <?php $__currentLoopData = $publicNavLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($navLink['href']); ?>" class="mobile-nav-link <?php echo e($navLink['active'] ? 'mobile-nav-link-active' : ''); ?>">
                        <i class="bi <?php echo e($loop->first ? 'bi-house-door' : 'bi-info-circle'); ?>"></i>
                        <span><?php echo e($navLink['label']); ?></span>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <details class="rounded-[1.25rem] border border-[#d8e5f7] bg-[#f8fbff] p-4" <?php if($helpMenuActive): ?> open <?php endif; ?>>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-[#0F2F6B]">
                            <span class="flex items-center gap-3">
                                <i class="bi bi-life-preserver"></i>
                                <span>Ajuda</span>
                            </span>
                            <i class="bi bi-chevron-down text-xs"></i>
                        </summary>

                        <div class="mobile-nav-submenu">
                            <?php $__currentLoopData = $publicHelpLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helpLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e($helpLink['href']); ?>" class="mobile-nav-submenu-link <?php echo e($helpLink['active'] ? 'mobile-nav-submenu-link-active' : ''); ?>">
                                <?php echo e($helpLink['label']); ?>

                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </details>
                </nav>

                <div class="mt-6 border-t border-[#e5effa] pt-6">
                    <?php if(auth()->guard()->guest()): ?>
                    <?php if(! $hideGuestLoginButton): ?>
                    <a href="<?php echo e(route('login')); ?>" class="flex items-center justify-center gap-2 rounded-2xl bg-[#0F2F6B] px-4 py-3 font-bold text-white transition hover:bg-[#F2A93B] hover:text-[#0F2F6B]">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Entrar</span>
                    </a>
                    <?php endif; ?>
                    <?php else: ?>
                    <?php if($isPatient): ?>
                    <div class="rounded-[1.4rem] border border-[#d8e5f7] bg-[#f8fbff] p-4">
                        <div class="flex items-center gap-3">
                            <span class="navbar-avatar shrink-0">
                                <?php if($avatarUrl): ?>
                                <img src="<?php echo e($avatarUrl); ?>" alt="Avatar de <?php echo e($user->name); ?>">
                                <?php else: ?>
                                <?php echo e($userInitial); ?>

                                <?php endif; ?>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-black text-[#0F2F6B]"><?php echo e($user->name); ?></p>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0F2F6B]/50">Paciente</p>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-2">
                            <a href="<?php echo e(route('patient.dashboard')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('patient.dashboard') ? 'mobile-nav-link-active' : ''); ?>">
                                <i class="bi bi-speedometer2"></i>
                                <span>Painel do paciente</span>
                            </a>
                            <a href="<?php echo e(route('patient.cart.show')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('patient.cart.*') ? 'mobile-nav-link-active' : ''); ?>">
                                <i class="bi bi-basket3"></i>
                                <span>Ver carrinho</span>
                            </a>
                            <a href="<?php echo e(route('patient.profile')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('patient.profile') ? 'mobile-nav-link-active' : ''); ?>">
                                <i class="bi bi-person-circle"></i>
                                <span>Meu perfil</span>
                            </a>
                            <a href="<?php echo e(route('patient.settings')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('patient.settings') ? 'mobile-nav-link-active' : ''); ?>">
                                <i class="bi bi-gear"></i>
                                <span>Configurações</span>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 font-bold text-red-600 transition hover:border-red-300 hover:bg-red-100">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Terminar sessão</span>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </aside>
    </div>
    <?php endif; ?>


    <?php echo $__env->yieldContent('content'); ?>
    <?php if($errors->any()): ?>
    <main class="<?php echo e($fullWidthLayout ? 'w-full px-4 py-6 lg:py-10' : 'max-w-7xl mx-auto px-4 py-6 lg:py-10'); ?>">
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-4 rounded-xl mb-6">
            <strong class="font-semibold">Verifique os campos informados:</strong>
            <ul class="mt-2 list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </main>
    <?php endif; ?>

    <?php if(! $hideLayoutChrome && ! $hideFooter): ?>
    <footer class="bg-[#0f2246] text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <div>
                <div class="text-4xl font-extrabold tracking-wide mb-3">
                    <span class="text-ideYellow">IDe</span><span>FaRm</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Encontre medicamentos em Moçambique, com informação de estoque e localização em tempo real.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-ideYellow hover:text-ideBlueDark transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-ideYellow hover:text-ideBlueDark transition"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-ideYellow hover:text-ideBlueDark transition"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-ideYellow hover:text-ideBlueDark transition"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Paginas</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('about')); ?>">Sobre nós</a></li>
                    
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('privacy')); ?>">Política de Privacidade</a></li>
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('terms')); ?>">Termos e Condições</a></li>
                    
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Centro de Ajuda</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('help.faq')); ?>">Perguntas frequentes (FAQ)</a></li>
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('help.tracking')); ?>">Rastreamento da reserva</a></li>
                    <li><a class="hover:text-ideYellow" href="<?php echo e(route('help.security')); ?>">Segurança e privacidade</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Contactos</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <span class="inline-flex w-5 justify-center shrink-0"><i class="bi bi-telephone-fill"></i></span>
                        <a class="hover:text-ideYellow leading-relaxed" href="<?php echo e(route('contact')); ?>">
                            <span class="block">(+258) 85 200 4000</span>
                            <span class="block">(+258) 86 400 0004</span>
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex w-5 justify-center shrink-0 mt-1"><i class="bi bi-envelope-fill"></i></span>
                        <a class="hover:text-ideYellow leading-relaxed" href="<?php echo e(route('contact')); ?>">
                            <span class="block">informacoes@idecommz.com</span>
                            <span class="block">idecommz@gmail.com</span>
                        </a>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="inline-flex w-5 justify-center shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                        <a class="hover:text-ideYellow leading-relaxed" href="<?php echo e(route('contact')); ?>">Beira, Sofala, Moçambique</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-gray-500 text-sm">
            <p>2026 © IdeFarm. Todos direitos reservados.</p>
            <div class="flex items-center gap-4 text-white/80">
                <img src="<?php echo e(asset('imagens/payment_methods_footer.png')); ?>"
                    alt="Métodos de pagamento"
                    class="h-7 w-auto object-contain">
            </div>
        </div>
    </footer>
    <?php elseif(! $hideLayoutChrome && $hideFooter && $basicFooter): ?>
    <footer class="mt-10 border-t border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <p class="text-xs text-gray-500 text-center">2026 &copy; IdeFarm</p>
        </div>
    </footer>
    <?php endif; ?>

    <div id="notificationDetailsModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[90]">
        <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-ideBlueDark">Detalhes da notificação</h3>
                <button type="button" id="closeNotificationDetailsModal" class="text-gray-500 hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div id="notificationDetailsCard" class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <p id="notificationDetailsTitle" class="text-sm font-semibold text-ideBlueDark">-</p>
                    <div id="notificationDetailsBadges" class="flex items-center gap-2"></div>
                </div>
                <p id="notificationDetailsMessage" class="text-sm text-gray-700 mt-1">-</p>
                <div class="mt-2 flex items-center justify-between">
                    <span id="notificationDetailsDaté" class="text-xs text-gray-500">-</span>
                    <span id="notificationDetailsType" class="text-xs text-gray-500 uppercase"></span>
                </div>
            </div>

            <div class="mt-4">
                <p class="text-sm font-semibold text-gray-700 mb-2">Dados adicionais</p>
                <ul id="notificationDetailsDataList" class="space-y-1 text-sm text-gray-700"></ul>
            </div>
        </div>
    </div>

    <?php if(auth()->check() && auth()->user()->role === 'pharmacy' && ($pharmacyUnreadNotificationsCount ?? 0) > 0): ?>
    <script id="pharmacy-notifications-preview-data" type="application/json">
        {
            !!json_encode(
                ($pharmacyNewNotifications ?? collect()) -
                >
                where('type', 'new_reservation') -
                >
                take(1) -
                >
                map(fn($notification) => [
                    'id' => (int) $notification - > id,
                    'title' => (string) $notification - > title,
                    'message' => (string) $notification - > message,
                ]) -
                >
                values() -
                >
                all(),
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
            ) !!
        }
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <?php if(session('status')): ?>
    <div id="statusToast"
        class="fixed right-5 top-20 z-[70] bg-white border border-gray-200 border-l-4 border-l-green-500 rounded-xl shadow-xl px-4 py-3 min-w-[280px] max-w-[420px] overflow-hidden">
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                <i class="bi bi-check-lg"></i>
            </span>
            <div>
                <p class="text-sm font-semibold text-green-700">Operação concluída</p>
                <p class="text-sm text-gray-700 mt-0.5"><?php echo e(session('status')); ?></p>
            </div>
        </div>
        <div class="status-toast-progress absolute left-0 bottom-0 h-1 bg-green-500 w-full"></div>
    </div>
    <?php endif; ?>

    <script>
        (() => {
            const reloadOverlay = document.getElementById('pageReloadOverlay');
            const reloadOverlayText = document.getElementById('pageReloadOverlayText');
            const siteHeader = document.querySelector('body > .site-header');
            let reloadFeedbackTimer = null;
            let siteHeaderGapFixRaf = null;

            const normalizeSiteHeaderTopGap = () => {
                if (!siteHeader) return;

                siteHeader.style.marginTop = '0px';
                const headerTop = Math.round(siteHeader.getBoundingClientRect().top || 0);
                if (headerTop > 0) {
                    siteHeader.style.marginTop = `${-headerTop}px`;
                }
            };

            const scheduleSiteHeaderTopGapNormalization = () => {
                if (!siteHeader) return;
                if (siteHeaderGapFixRaf) {
                    window.cancelAnimationFrame(siteHeaderGapFixRaf);
                }
                siteHeaderGapFixRaf = window.requestAnimationFrame(() => {
                    normalizeSiteHeaderTopGap();
                    siteHeaderGapFixRaf = null;
                });
            };

            const showReloadFeedback = (message = 'A processar...') => {
                if (!reloadOverlay) return;
                if (reloadOverlayText) {
                    reloadOverlayText.textContent = String(message || 'A processar...');
                }
                reloadOverlay.style.display = 'flex';
                if (reloadFeedbackTimer) {
                    window.clearTimeout(reloadFeedbackTimer);
                }
                reloadFeedbackTimer = window.setTimeout(() => {
                    hideReloadFeedback();
                }, 12000);
            };
            const hideReloadFeedback = () => {
                if (!reloadOverlay) return;
                if (reloadFeedbackTimer) {
                    window.clearTimeout(reloadFeedbackTimer);
                    reloadFeedbackTimer = null;
                }
                reloadOverlay.style.display = 'none';
            };

            const ensureResponsiveTables = () => {
                document.querySelectorAll('table').forEach((table) => {
                    if (!(table instanceof HTMLTableElement)) return;
                    if (table.dataset.responsiveReady === '1') return;

                    const parent = table.parentElement;
                    if (!parent) return;

                    if (!table.closest('.overflow-x-auto')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'overflow-x-auto';
                        parent.insertBefore(wrapper, table);
                        wrapper.appendChild(table);
                    }

                    const columns = table.querySelectorAll('thead th').length;
                    if (columns >= 5 && !table.style.minWidth) {
                        table.style.minWidth = '640px';
                    }

                    table.dataset.responsiveReady = '1';
                });
            };

            window.showReloadFeedback = showReloadFeedback;
            window.hideReloadFeedback = hideReloadFeedback;
            window.addEventListener('beforeunload', () => showReloadFeedback('A processar...'));
            window.addEventListener('pageshow', () => hideReloadFeedback());
            scheduleSiteHeaderTopGapNormalization();
            window.addEventListener('load', scheduleSiteHeaderTopGapNormalization);
            window.addEventListener('resize', scheduleSiteHeaderTopGapNormalization);

            document.addEventListener('click', (event) => {
                const anchor = event.target.closest('a[href]');
                if (!anchor) return;
                const href = anchor.getAttribute('href') || '';
                if (!href || href.startsWith('#') || anchor.target === '_blank' || anchor.hasAttribute('download')) return;
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

                const targetUrl = new URL(anchor.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) return;

                showReloadFeedback('A processar...');
            }, true);

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.classList.contains('js-ajax-crud-form')) return;
                showReloadFeedback('A processar...');
            }, true);

            ensureResponsiveTables();
        })();
    </script>

    <script>
        AOS.init({
            duration: 700,
            once: true
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const navbarThemeToggleForm = document.getElementById('navbarThemeToggleForm');
        const navbarThemeToggleButton = document.getElementById('navbarThemeToggleButton');
        const navbarThemeToggleIcon = document.getElementById('navbarThemeToggleIcon');
        const navbarProfileMenuToggle = document.getElementById('navbarProfileMenuToggle');
        const navbarProfileMenu = document.getElementById('navbarProfileMenu');
        const navbarNotificationsToggle = document.getElementById('navbarNotificationsToggle');
        const navbarNotificationsMenu = document.getElementById('navbarNotificationsMenu');
        const helpMenuToggle = document.getElementById('helpMenuToggle');
        const helpMenu = document.getElementById('helpMenu');
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const mobileSidebarClose = document.getElementById('mobileSidebarClose');
        const mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
        const mobileSidebarContainer = document.getElementById('mobileSidebarContainer');
        const mobileSidebarPanel = document.getElementById('mobileSidebarPanel');
        const notificationDetailsModal = document.getElementById('notificationDetailsModal');
        const closeNotificationDetailsModal = document.getElementById('closeNotificationDetailsModal');
        const notificationDetailsCard = document.getElementById('notificationDetailsCard');
        const notificationDetailsTitle = document.getElementById('notificationDetailsTitle');
        const notificationDetailsMessage = document.getElementById('notificationDetailsMessage');
        const notificationDetailsType = document.getElementById('notificationDetailsType');
        const notificationDetailsDaté = document.getElementById('notificationDetailsDaté');
        const notificationDetailsBadges = document.getElementById('notificationDetailsBadges');
        const notificationDetailsDataList = document.getElementById('notificationDetailsDataList');
        let mobileSidebarHideTimer = null;

        const setMobileSidebarOpen = (open) => {
            if (!mobileSidebarContainer || !mobileSidebarPanel) return;

            if (mobileSidebarHideTimer) {
                window.clearTimeout(mobileSidebarHideTimer);
                mobileSidebarHideTimer = null;
            }

            mobileSidebarToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
            mobileSidebarContainer.setAttribute('aria-hidden', open ? 'false' : 'true');
            document.body.classList.toggle('navbar-open', open);

            if (open) {
                mobileSidebarContainer.classList.remove('hidden');
                window.requestAnimationFrame(() => {
                    mobileSidebarContainer.classList.add('is-open');
                    mobileSidebarPanel.classList.add('is-open');
                });
                return;
            }

            mobileSidebarContainer.classList.remove('is-open');
            mobileSidebarPanel.classList.remove('is-open');
            mobileSidebarHideTimer = window.setTimeout(() => {
                mobileSidebarContainer.classList.add('hidden');
            }, 260);
        };

        const postFormAsJson = async (form) => {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Falha ao processar a solicitação.');
            }

            return response.json().catch(() => ({}));
        };

        const updateUnreadBadges = () => {
            const unreadCount = document.querySelectorAll('.js-mark-read-form').length;
            document.querySelectorAll('.js-unread-badge').forEach((badge) => {
                if (unreadCount <= 0) {
                    badge.classList.add('hidden');
                    badge.textContent = '0';
                    return;
                }
                badge.classList.remove('hidden');
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
            });
        };

        const ensureEmptyNotificationState = () => {
            const menu = document.getElementById('navbarNotificationsMenu');
            if (!menu) return;

            const hasUnreadAction = menu.querySelector('.js-mark-read-form');
            if (hasUnreadAction) return;
            if (menu.querySelector('[data-notification-empty="1"]')) return;

            const body = menu.querySelector('.max-h-80');
            if (!body) return;
            const p = document.createElement('p');
            p.className = 'px-2 py-2 text-xs text-gray-500';
            p.setAttribute('data-notification-empty', '1');
            p.textContent = 'Sem notificações pendentes.';
            body.appendChild(p);
        };

        navbarThemeToggleButton?.addEventListener('click', async () => {
            if (!navbarThemeToggleForm) return;
            navbarThemeToggleButton.disabled = true;
            try {
                const payload = await postFormAsJson(navbarThemeToggleForm);
                const darkMode = Boolean(payload?.dark_mode);
                document.body.classList.toggle('theme-dark', darkMode);
                if (navbarThemeToggleIcon) {
                    navbarThemeToggleIcon.className = darkMode ?
                        'bi bi-moon-stars-fill text-base' :
                        'bi bi-brightness-high-fill text-base';
                }
                navbarThemeToggleButton.title = darkMode ? 'Desativar modo escuro' : 'Ativar modo escuro';
            } catch (error) {
                console.error(error);
            } finally {
                navbarThemeToggleButton.disabled = false;
            }
        });

        document.querySelectorAll('.js-mark-read-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) submitButton.disabled = true;
                try {
                    await postFormAsJson(form);
                    form.closest('[data-notification-item]')?.remove();
                    updateUnreadBadges();
                    ensureEmptyNotificationState();
                } catch (error) {
                    console.error(error);
                    if (submitButton) submitButton.disabled = false;
                }
            });
        });

        document.querySelectorAll('.js-mark-all-read-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) submitButton.disabled = true;
                try {
                    await postFormAsJson(form);
                    form.closest('#navbarNotificationsMenu')
                        ?.querySelectorAll('[data-notification-item]')
                        .forEach((item) => item.remove());
                    updateUnreadBadges();
                    ensureEmptyNotificationState();
                } catch (error) {
                    console.error(error);
                    if (submitButton) submitButton.disabled = false;
                }
            });
        });

        updateUnreadBadges();

        const initClientSideTablePagination = () => {
            const pageSize = 8;
            document.querySelectorAll('table').forEach((table) => {
                if (table.dataset.clientPaginationInit === '1') return;

                const tbody = table.querySelector('tbody');
                if (!tbody) return;

                const rows = Array.from(tbody.querySelectorAll(':scope > tr'));
                if (rows.length <= pageSize) return;

                table.dataset.clientPaginationInit = '1';
                let currentPage = 1;
                const totalPages = Math.max(1, Math.ceil(rows.length / pageSize));

                const controls = document.createElement('div');
                controls.className = 'mt-3 flex items-center justify-end gap-2 text-sm';
                controls.innerHTML = `
                <button type="button" data-page-action="prev" class="px-3 py-1.5 rounded-md border border-gray-300 hover:bg-gray-50 transition">Anterior</button>
                <span data-page-info class="text-gray-600">Página 1 de ${totalPages}</span>
                <button type="button" data-page-action="next" class="px-3 py-1.5 rounded-md border border-gray-300 hover:bg-gray-50 transition">Próxima</button>
            `;

                const prevButton = controls.querySelector('[data-page-action="prev"]');
                const nextButton = controls.querySelector('[data-page-action="next"]');
                const pageInfo = controls.querySelector('[data-page-info]');

                const renderPage = () => {
                    const start = (currentPage - 1) * pageSize;
                    const end = start + pageSize;

                    rows.forEach((row, index) => {
                        row.style.display = index >= start && index < end ? '' : 'none';
                    });

                    if (pageInfo) {
                        pageInfo.textContent = `Página ${currentPage} de ${totalPages}`;
                    }
                    if (prevButton) {
                        prevButton.disabled = currentPage <= 1;
                        prevButton.classList.toggle('opacity-50', currentPage <= 1);
                        prevButton.classList.toggle('cursor-not-allowed', currentPage <= 1);
                    }
                    if (nextButton) {
                        nextButton.disabled = currentPage >= totalPages;
                        nextButton.classList.toggle('opacity-50', currentPage >= totalPages);
                        nextButton.classList.toggle('cursor-not-allowed', currentPage >= totalPages);
                    }
                };

                prevButton?.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage -= 1;
                        renderPage();
                    }
                });

                nextButton?.addEventListener('click', () => {
                    if (currentPage < totalPages) {
                        currentPage += 1;
                        renderPage();
                    }
                });

                const host = table.closest('.overflow-x-auto') ?? table.parentElement;
                host?.insertAdjacentElement('afterend', controls);
                renderPage();
            });
        };

        initClientSideTablePagination();
        navbarProfileMenuToggle?.addEventListener('click', () => {
            navbarProfileMenu?.classList.toggle('hidden');
            navbarNotificationsMenu?.classList.add('hidden');
        });
        navbarNotificationsToggle?.addEventListener('click', () => {
            navbarNotificationsMenu?.classList.toggle('hidden');
            navbarProfileMenu?.classList.add('hidden');
        });
        helpMenuToggle?.addEventListener('click', (event) => {
            event.preventDefault();
            helpMenu?.classList.toggle('hidden');
            const isOpen = !helpMenu?.classList.contains('hidden');
            helpMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navbarProfileMenu?.classList.add('hidden');
            navbarNotificationsMenu?.classList.add('hidden');
        });
        mobileSidebarToggle?.addEventListener('click', () => {
            const isOpen = mobileSidebarToggle.getAttribute('aria-expanded') === 'true';
            setMobileSidebarOpen(!isOpen);
        });
        mobileSidebarClose?.addEventListener('click', () => setMobileSidebarOpen(false));
        mobileSidebarBackdrop?.addEventListener('click', () => setMobileSidebarOpen(false));
        mobileSidebarPanel?.querySelectorAll('a[href]')?.forEach((link) => {
            link.addEventListener('click', () => setMobileSidebarOpen(false));
        });
        document.addEventListener('click', (event) => {
            if (navbarProfileMenu && navbarProfileMenuToggle) {
                if (!navbarProfileMenu.contains(event.target) && !navbarProfileMenuToggle.contains(event.target)) {
                    navbarProfileMenu.classList.add('hidden');
                }
            }
            if (navbarNotificationsMenu && navbarNotificationsToggle) {
                if (!navbarNotificationsMenu.contains(event.target) && !navbarNotificationsToggle.contains(event.target)) {
                    navbarNotificationsMenu.classList.add('hidden');
                }
            }
            if (helpMenu && helpMenuToggle) {
                if (!helpMenu.contains(event.target) && !helpMenuToggle.contains(event.target)) {
                    helpMenu.classList.add('hidden');
                    helpMenuToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            helpMenu?.classList.add('hidden');
            helpMenuToggle?.setAttribute('aria-expanded', 'false');
            setMobileSidebarOpen(false);
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                setMobileSidebarOpen(false);
            }
        });
        const openNotificationDetailButtons = document.querySelectorAll('.open-notification-detail');
        openNotificationDetailButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const payload = button.getAttribute('data-notification') || '{}';
                let data = {};
                try {
                    data = JSON.parse(payload);
                } catch (error) {
                    data = {};
                }

                const sanitizeNotificationText = (text) => String(text || '')
                    .replace(/Ã¡/g, 'á')
                    .replace(/Ã /g, 'à')
                    .replace(/Ã¢/g, 'â')
                    .replace(/Ã£/g, 'ã')
                    .replace(/Ã©/g, 'é')
                    .replace(/Ãª/g, 'ê')
                    .replace(/Ã­/g, 'í')
                    .replace(/Ã³/g, 'ó')
                    .replace(/Ãµ/g, 'õ')
                    .replace(/Ãº/g, 'ú')
                    .replace(/Ã§/g, 'ç')
                    .replace(/Âº/g, 'º')
                    .replace(/Âª/g, 'ª')
                    .replace(/Â/g, '')
                    .replace(/Reserva\s*#\d+/gi, '')
                    .replace(/\s+([,.:;!?])/g, '$1')
                    .replace(/\s{2,}/g, ' ')
                    .trim();

                notificationDetailsTitle.textContent = sanitizeNotificationText(data.title) || '-';
                notificationDetailsMessage.textContent = sanitizeNotificationText(data.message) || '-';
                const hiddenNotificationTypes = ['validity_alert', 'new_reservation', 'reserva_existente'];
                notificationDetailsType.textContent = hiddenNotificationTypes.includes(data.type) ? '' : (data.type || '');
                notificationDetailsDaté.textContent = data.date || '-';
                notificationDetailsBadges.innerHTML = '';

                const level = (data.level || '').toString().toLowerCase();
                if (level !== '') {
                    const badge = document.createElement('span');
                    badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold';
                    if (level === 'critical') {
                        badge.classList.add('bg-red-100', 'text-red-700');
                        badge.textContent = 'Crítico';
                    } else if (level === 'warning') {
                        badge.classList.add('bg-amber-100', 'text-amber-700');
                        badge.textContent = 'Atenção';
                    } else if (level === 'new') {
                        badge.classList.add('bg-blue-100', 'text-blue-700');
                        badge.textContent = 'Nova';
                    } else if (level === 'read') {
                        badge.classList.add('bg-gray-200', 'text-gray-700');
                        badge.textContent = 'Lida';
                    } else {
                        badge.classList.add('bg-gray-200', 'text-gray-700');
                        badge.textContent = data.level;
                    }
                    notificationDetailsBadges.appendChild(badge);
                }

                const detailsData = data.data && typeof data.data === 'object' ? data.data : {};
                const hiddenDataKeys = new Set([
                    'reservation_id',
                    'patient_id',
                    'medicamento_id',
                    'farmacia_id',
                    'licenca',
                    'numero_licenca',
                    'cnpj',
                    'email',
                    'telefone',
                    'phone',
                    'address',
                    'endereco',
                    'latitude',
                    'longitude',
                ]);
                notificationDetailsDataList.innerHTML = '';
                const entries = Object.entries(detailsData).filter(([key]) => !hiddenDataKeys.has(key));
                if (entries.length === 0) {
                    const emptyItem = document.createElement('li');
                    emptyItem.className = 'text-xs text-gray-500';
                    emptyItem.textContent = 'Sem dados adicionais para esta notificação.';
                    notificationDetailsDataList.appendChild(emptyItem);
                } else {
                    const labelMap = {
                        quantidade: 'Quantidade',
                        produtos: 'Produtos',
                        farmaco: 'Fármaco',
                        fármaco: 'Fármaco',
                        validade: 'Validade',
                        paciente: 'Paciente',
                        itens: 'Itens',
                        reserva_farmacia_id: 'Reserva',
                        preco: 'Preço',
                        estado_pagamento: 'Estado do pagamento',
                        nome_medicamento: 'Nome do fármaco',
                        quantidade: 'Quantidade',
                        metodo_pagamento: 'Método de pagamento',
                    };
                    entries.forEach(([key, value]) => {
                        const row = document.createElement('li');
                        row.className = 'rounded-md border border-gray-200 bg-white px-2 py-1';

                        const normalizedKey = labelMap[key] || key.replace(/_/g, ' ');
                        if (Array.isArray(value)) {
                            const list = document.createElement('ul');
                            list.className = 'mt-1 space-y-1';

                            value.forEach((item, index) => {
                                const subItem = document.createElement('li');
                                subItem.className = 'text-xs border border-gray-200 rounded px-2 py-1 bg-gray-50';

                                if (item && typeof item === 'object') {
                                    const produtoNome = item.farmaco || item.fármaco || item.nome || `Item ${index + 1}`;
                                    const produtoValidade = item.validade || 'Não informada';
                                    const quantidade = item.quantidade !== undefined ? ` | Quantidade: ${item.quantidade}` : '';
                                    const preco = item.preco !== undefined ? ` | Preço: ${Number(item.preco).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}` : '';
                                    const estadoPagamento = item.estado_pagamento ? ` | Pagamento: ${item.estado_pagamento}` : '';
                                    subItem.innerHTML = `<span class="font-semibold">${produtoNome}</span>${quantidade}${preco}${estadoPagamento} | Validade: ${produtoValidade}`;
                                } else {
                                    subItem.textContent = String(item);
                                }

                                list.appendChild(subItem);
                            });

                            row.innerHTML = `<span class="font-semibold">${normalizedKey}:</span>`;
                            row.appendChild(list);
                        } else if (value && typeof value === 'object') {
                            const objectDetails = Object.entries(value)
                                .filter(([objKey]) => !hiddenDataKeys.has(objKey))
                                .map(([objKey, objValue]) => `${labelMap[objKey] || objKey}: ${String(objValue)}`)
                                .join(' | ');
                            row.innerHTML = `<span class="font-semibold">${normalizedKey}:</span> <span>${objectDetails}</span>`;
                        } else {
                            row.innerHTML = `<span class="font-semibold">${normalizedKey}:</span> <span>${String(value)}</span>`;
                        }

                        notificationDetailsDataList.appendChild(row);
                    });
                }

                if (level === 'critical') {
                    notificationDetailsCard.className = 'rounded-xl border border-red-200 bg-red-50 p-4';
                } else if (level === 'warning') {
                    notificationDetailsCard.className = 'rounded-xl border border-amber-200 bg-amber-50 p-4';
                } else if (level === 'new') {
                    notificationDetailsCard.className = 'rounded-xl border border-blue-200 bg-blue-50 p-4';
                } else {
                    notificationDetailsCard.className = 'rounded-xl border border-gray-200 bg-gray-50 p-4';
                }

                notificationDetailsModal?.classList.remove('hidden');
                notificationDetailsModal?.classList.add('flex');
            });
        });

        closeNotificationDetailsModal?.addEventListener('click', () => {
            notificationDetailsModal?.classList.add('hidden');
            notificationDetailsModal?.classList.remove('flex');
        });
        notificationDetailsModal?.addEventListener('click', (event) => {
            if (event.target === notificationDetailsModal) {
                notificationDetailsModal.classList.add('hidden');
                notificationDetailsModal.classList.remove('flex');
            }
        });

        const statusToast = document.getElementById('statusToast');
        const animateToastAndAutoClose = (toast, durationMs = 3500) => {
            const progress = toast?.querySelector('.status-toast-progress');
            if (progress) {
                progress.style.transition = `width ${durationMs}ms linear`;
                requestAnimationFrame(() => {
                    progress.style.width = '0%';
                });
            }

            setTimeout(() => {
                toast.style.transition = 'opacity 250ms ease, transform 250ms ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                setTimeout(() => toast.remove(), 260);
            }, durationMs);
        };

        const sanitizeToastMessage = (text) => String(text || '')
            .replace(/#\d+/g, '')
            .replace(/\s{2,}/g, ' ')
            .trim();

        const showStatusToast = (message) => {
            const toast = document.createElement('div');
            toast.id = 'statusToast';
            toast.className = 'fixed right-5 top-20 z-[70] bg-white border border-gray-200 border-l-4 border-l-green-500 rounded-xl shadow-xl px-4 py-3 min-w-[280px] max-w-[420px] overflow-hidden';
            toast.innerHTML = `
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-check-lg"></i>
                </span>
                <div>
                    <p class="text-sm font-semibold text-green-700">Operação concluída</p>
                    <p class="text-sm text-gray-700 mt-0.5"></p>
                </div>
            </div>
            <div class="status-toast-progress absolute left-0 bottom-0 h-1 bg-green-500 w-full"></div>
        `;

            toast.querySelector('p:last-child').textContent = sanitizeToastMessage(message);
            document.body.appendChild(toast);
            animateToastAndAutoClose(toast, 3500);
        };

        if (statusToast) {
            const statusMessageEl = statusToast.querySelector('p:last-child');
            let statusMessage = '';
            if (statusMessageEl) {
                statusMessage = sanitizeToastMessage(statusMessageEl.textContent);
                statusMessageEl.textContent = statusMessage;
            }

            const statusKey = `flash:${statusMessage}`;
            if (statusMessage && sessionStorage.getItem(statusKey)) {
                statusToast.remove();
            } else {
                if (statusMessage) {
                    sessionStorage.setItem(statusKey, '1');
                }
                animateToastAndAutoClose(statusToast, 3500);
            }
        } else {
            const storedStatus = sessionStorage.getItem('status_toast');
            if (storedStatus) {
                sessionStorage.removeItem('status_toast');
                showStatusToast(storedStatus);
            }
        }

        const notificationPreviewJson = document.getElementById('pharmacy-notifications-preview-data')?.textContent || '[]';
        const notificationPreview = JSON.parse(notificationPreviewJson);
        if (Array.isArray(notificationPreview) && notificationPreview.length > 0) {
            const item = notificationPreview[0];
            const previewId = String(item.id || `${item.title || ''}|${item.message || ''}`);
            const previewKey = `preview:${previewId}`;
            if (!sessionStorage.getItem(previewKey)) {
                sessionStorage.setItem(previewKey, '1');

                const preview = document.createElement('div');
                preview.className = 'fixed right-5 top-20 z-[75] bg-white border border-gray-200 border-l-4 border-l-green-500 rounded-xl shadow-xl px-4 py-3 min-w-[280px] max-w-[420px] overflow-hidden';
                preview.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                        <i class="bi bi-check-lg"></i>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-green-700">Nova reserva</p>
                        <p class="text-sm text-gray-700 mt-0.5"></p>
                    </div>
                </div>
                <div class="status-toast-progress absolute left-0 bottom-0 h-1 bg-green-500 w-full"></div>
            `;
                preview.querySelector('p:last-child').textContent = sanitizeToastMessage(item.message || item.title || 'Existe uma nova atualização.');
                document.body.appendChild(preview);
                animateToastAndAutoClose(preview, 4500);
            }
        }
    </script>

    <script>
        (() => {
            const initFilterBlock = (block, scope = document) => {
                const tableId = block.dataset.tableId;
                if (!tableId) return;

                const table = scope.getElementById(tableId) || document.getElementById(tableId);
                if (!table) return;

                let rows = Array.from(table.querySelectorAll('tbody tr'));
                if (rows.length === 0) {
                    rows = Array.from(table.querySelectorAll('[data-filter-row]'));
                }
                if (rows.length === 0) return;

                const searchInput = block.querySelector('[data-table-search]');
                const selects = Array.from(block.querySelectorAll('[data-table-filter]'));

                const normalize = (value) => String(value || '').toLowerCase().trim();

                const applyFilters = () => {
                    const query = searchInput ? normalize(searchInput.value) : '';
                    const filters = selects
                        .map((select) => ({
                            key: select.dataset.filterKey || '',
                            value: normalize(select.value),
                        }))
                        .filter((filter) => filter.key !== '');

                    rows.forEach((row) => {
                        let visible = true;
                        if (query) {
                            const haystack = normalize(row.dataset.searchText || row.textContent);
                            if (!haystack.includes(query)) {
                                visible = false;
                            }
                        }

                        for (const filter of filters) {
                            if (!filter.value) continue;
                            const rowValue = normalize(row.dataset[filter.key] || '');
                            if (rowValue !== filter.value) {
                                visible = false;
                                break;
                            }
                        }

                        row.classList.toggle('hidden', !visible);
                    });
                };

                if (searchInput && searchInput.dataset.filterBound !== '1') {
                    searchInput.addEventListener('input', applyFilters);
                    searchInput.dataset.filterBound = '1';
                }
                selects.forEach((select) => {
                    if (select.dataset.filterBound === '1') return;
                    select.addEventListener('change', applyFilters);
                    select.dataset.filterBound = '1';
                });
                applyFilters();
            };

            const createAutoFilterBlock = (table, scope = document) => {
                const tableId = table.id || `app-auto-table-${Math.random().toString(36).slice(2, 9)}`;
                table.id = tableId;

                const existing = scope.querySelector(`[data-app-table-filter][data-table-id="${tableId}"]`)
                    || scope.querySelector(`[data-pharmacy-table-filter][data-table-id="${tableId}"]`)
                    || document.querySelector(`[data-app-table-filter][data-table-id="${tableId}"]`)
                    || document.querySelector(`[data-pharmacy-table-filter][data-table-id="${tableId}"]`);
                if (existing) return null;

                const rows = table.querySelectorAll('tbody tr');
                if (rows.length < 4) return null;

                const host = table.closest('.overflow-x-auto')?.parentElement;
                if (!host) return null;

                const wrapper = document.createElement('div');
                wrapper.className = 'mb-3 flex items-center gap-2';
                wrapper.setAttribute('data-app-table-filter', '');
                wrapper.setAttribute('data-table-id', tableId);
                wrapper.innerHTML = `
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar na tabela"
                               class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    </div>
                `;
                host.insertBefore(wrapper, host.firstChild);
                return wrapper;
            };

            window.initAppTableFilters = (scope = document) => {
                scope.querySelectorAll('[data-app-table-filter], [data-pharmacy-table-filter]')
                    .forEach((block) => initFilterBlock(block, scope));

                scope.querySelectorAll('table').forEach((table) => {
                    const block = createAutoFilterBlock(table, scope);
                    if (block) {
                        initFilterBlock(block, scope);
                    }
                });
            };

            window.initAppTableFilters(document);
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/layouts/app.blade.php ENDPATH**/ ?>