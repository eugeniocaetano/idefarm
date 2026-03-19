<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'IdeFarm'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        body {
            font-family: "Manrope", sans-serif;
            background: var(--page-bg);
            color: var(--page-fg);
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

        body.theme-dark header {
            background: rgba(15, 23, 42, 0.95) !important;
            border-color: #1f2937 !important;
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
    </style>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="<?php echo e(auth()->check() && (bool) auth()->user()->dark_mode ? 'theme-dark' : ''); ?>">
<?php
    $hideLayoutChrome = trim($__env->yieldContent('hide_layout_chrome')) === '1';
    $hideFooter = trim($__env->yieldContent('hide_footer')) === '1';
    $basicFooter = trim($__env->yieldContent('basic_footer')) === '1';
    $hideGuestLoginButton = trim($__env->yieldContent('hide_guest_login_button')) === '1';
?>

<?php if(! $hideLayoutChrome): ?>
<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-[#d8e5f7] shadow-sm">
    <?php
        $usuarioAutenticado = auth()->user();
        $papelUsuario = strtolower((string) ($usuarioAutenticado->role ?? 'guest'));
        $papelNormalizado = match ($papelUsuario) {
            'administrador' => 'admin',
            'farmacia' => 'pharmacy',
            'paciente' => 'patient',
            default => $papelUsuario,
        };
    ?>
    <div class="max-w-7xl mx-auto px-4 h-[74px] flex items-center justify-between gap-3">
        <div class="flex items-center gap-4 min-w-0">
        <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 min-w-0">
            <img src="<?php echo e(asset('imagens/logo.jpg')); ?>" alt="IdeFarm logo" class="w-11 h-11 rounded-full object-cover ring-2 ring-[#d9a441]/45 shadow-sm">
            <span class="text-[1.9rem] sm:text-[2rem] md:text-[2.3rem] leading-none font-extrabold tracking-tight whitespace-nowrap">
                <span class="text-ideYellow">Ide</span><span class="text-ideBlueDark">Farm</span>
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-4 text-sm font-semibold text-ideBlueDark">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('home')); ?>" class="hover:text-ideBlue transition">Início</a>
                <a href="<?php echo e(route('home')); ?>" class="hover:text-ideBlue transition">Buscar Fármacos</a>
                <a href="<?php echo e(route('home')); ?>#como-funciona" class="hover:text-ideBlue transition">Como funciona</a>
                <a href="<?php echo e(route('help.faq')); ?>" class="hover:text-ideBlue transition">Ajuda/FAQ</a>
            <?php else: ?>
                <?php if($papelNormalizado === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="hover:text-ideBlue transition">Painel</a>
                    <a href="<?php echo e(route('admin.saude')); ?>" class="hover:text-ideBlue transition">Saúde do Sistema</a>
                    <a href="<?php echo e(route('admin.comunicados')); ?>" class="hover:text-ideBlue transition">Comunicados</a>
                    <a href="<?php echo e(route('admin.dashboard')); ?>#admin-notifications" class="hover:text-ideBlue transition inline-flex items-center gap-1">
                        Notificações
                        <?php if(($adminUnreadNotificationsCount ?? 0) > 0): ?>
                            <span class="js-unread-badge inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[11px]">
                                <?php echo e(($adminUnreadNotificationsCount ?? 0) > 99 ? '99+' : ($adminUnreadNotificationsCount ?? 0)); ?>

                            </span>
                        <?php endif; ?>
                    </a>
                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-700 px-2 py-0.5 text-xs"><?php echo e($currentEnvironmentLabel ?? 'Homologação'); ?></span>
                <?php elseif($papelNormalizado === 'pharmacy'): ?>
                    <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="hover:text-ideBlue transition">Painel</a>
                    <a href="<?php echo e(route('pharmacy.dashboard')); ?>#pharm-catalog" class="hover:text-ideBlue transition">Catálogo de Fármacos</a>
                    <a href="<?php echo e(route('pharmacy.dashboard')); ?>#pharm-reservations" class="hover:text-ideBlue transition">Reservas</a>
                    <a href="<?php echo e(route('pharmacy.medicines.create')); ?>" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-ideBlue text-white hover:bg-ideBlueDark transition">Novo Fármaco</a>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" class="hover:text-ideBlue transition">Início</a>
                    <a href="<?php echo e(route('home')); ?>" class="hover:text-ideBlue transition">Buscar Fármacos</a>
                    <a href="<?php echo e(route('patient.dashboard')); ?>#patient-reservations" class="hover:text-ideBlue transition">Minhas Reservas</a>
                    <a href="<?php echo e(route('patient.dashboard')); ?>#patient-reservations" class="hover:text-ideBlue transition">Histórico</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <?php if(!auth()->check() || $papelNormalizado === 'patient'): ?>
                <form action="<?php echo e(route('public.search')); ?>" method="GET" class="hidden md:flex items-center bg-white border border-[#d8e5f7] rounded-lg overflow-hidden">
                    <input type="text" name="q" placeholder="Buscar fármacos..." class="w-52 px-3 py-2 text-sm focus:outline-none" required>
                    <button type="submit" class="px-3 py-2 bg-ideBlue text-white text-sm hover:bg-ideBlueDark transition">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            <?php endif; ?>

            <a href="<?php echo e(route('contact')); ?>" class="hidden md:inline-flex text-sm font-semibold text-ideBlueDark hover:text-ideBlue transition">
                Suporte
            </a>

            <?php if(auth()->guard()->guest()): ?>
                <?php if(! $hideGuestLoginButton): ?>
                    <a href="<?php echo e(route('login')); ?>"
                       class="md:hidden bg-ideBlue text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-ideBlueDark transition">
                        Entrar
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <div class="flex items-center gap-2">
            <?php if(auth()->guard()->guest()): ?>
                <?php if(! $hideGuestLoginButton): ?>
                    <div class="hidden md:flex items-center gap-2">
                        <div class="relative group">
                            <button type="button" class="border border-[#d8e5f7] text-ideBlueDark px-3 py-2 rounded-lg text-sm font-semibold hover:bg-gray-50 transition">
                                Criar conta
                            </button>
                            <div class="hidden group-hover:block absolute right-0 top-11 w-44 bg-white border border-gray-200 rounded-xl shadow-lg p-2 z-40">
                                <a href="<?php echo e(route('register.patient')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">Paciente</a>
                                <a href="<?php echo e(route('register.pharmacy')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">Farmácia</a>
                            </div>
                        </div>
                        <a href="<?php echo e(route('login')); ?>"
                           class="bg-ideBlue text-white px-4 py-2 rounded-lg font-semibold hover:bg-ideBlueDark transition">
                            Entrar
                        </a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <?php if(trim($__env->yieldContent('navbar_avatar_menu')) !== '0'): ?>
                    <form id="navbarThemeToggleForm" method="POST" action="<?php echo e(route('theme.toggle')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="button"
                                id="navbarThemeToggleButton"
                                class="relative w-10 h-10 rounded-full border border-[#d8e5f7] text-ideBlueDark flex items-center justify-center bg-white hover:bg-[#f4f8ff] transition"
                                title="<?php echo e((bool) ($usuarioAutenticado->dark_mode ?? false) ? 'Desativar modo escuro' : 'Ativar modo escuro'); ?>">
                            <?php if((bool) ($usuarioAutenticado->dark_mode ?? false)): ?>
                                <i id="navbarThemeToggleIcon" class="bi bi-moon-stars-fill text-base"></i>
                            <?php else: ?>
                                <i id="navbarThemeToggleIcon" class="bi bi-brightness-high-fill text-base"></i>
                            <?php endif; ?>
                        </button>
                    </form>
                    <?php if($papelNormalizado === 'pharmacy'): ?>
                        <div class="relative">
                            <button type="button"
                                    id="navbarNotificationsToggle"
                                    class="relative w-10 h-10 rounded-full border border-[#d8e5f7] text-ideBlueDark flex items-center justify-center bg-white hover:bg-[#f4f8ff] transition"
                                    title="Notificações">
                                <i class="bi bi-bell text-lg"></i>
                                <?php if(($pharmacyUnreadNotificationsCount ?? 0) > 0): ?>
                                    <span class="js-unread-badge absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-ideBlue text-white text-[11px] leading-[18px] font-bold text-center">
                                        <?php echo e($pharmacyUnreadNotificationsCount > 99 ? '99+' : $pharmacyUnreadNotificationsCount); ?>

                                    </span>
                                <?php endif; ?>
                                <?php if(($pharmacyValidityCriticalCount ?? 0) > 0): ?>
                                    <span class="absolute -bottom-1 -right-1 min-w-[16px] h-[16px] px-1 rounded-full bg-red-600 text-white text-[10px] leading-[16px] font-bold text-center">
                                        <?php echo e($pharmacyValidityCriticalCount > 99 ? '99+' : $pharmacyValidityCriticalCount); ?>

                                    </span>
                                <?php endif; ?>
                                <?php if(($pharmacyValidityWarningCount ?? 0) > 0): ?>
                                    <span class="absolute -bottom-1 -left-1 min-w-[16px] h-[16px] px-1 rounded-full bg-amber-500 text-white text-[10px] leading-[16px] font-bold text-center">
                                        <?php echo e($pharmacyValidityWarningCount > 99 ? '99+' : $pharmacyValidityWarningCount); ?>

                                    </span>
                                <?php endif; ?>
                            </button>
                            <div id="navbarNotificationsMenu"
                                 class="hidden absolute right-0 top-12 w-80 bg-white border border-gray-200 rounded-xl shadow-xl p-2 z-40">
                                <div class="flex items-center justify-between px-2 py-2 border-b border-gray-100">
                                    <p class="font-semibold text-sm text-ideBlueDark">Notificações</p>
                                    <form method="POST" action="<?php echo e(route('pharmacy.notifications.read_all')); ?>" class="js-mark-all-read-form">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-xs text-ideBlue hover:underline">Marcar todas como lidas</button>
                                    </form>
                                </div>

                                <div class="max-h-80 overflow-auto">
                                    <div class="px-2 pt-2 pb-1 text-[11px] uppercase tracking-wide text-gray-500">Validade</div>
                                <?php if(($pharmacyValidityAlerts ?? collect())->isEmpty()): ?>
                                    <p class="px-2 py-2 text-xs text-gray-500">Sem alertas de validade.</p>
                                <?php else: ?>
                                        <?php $__currentLoopData = ($pharmacyValidityAlerts ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $validityDetail = [
                                                'title' => (string) ($alert['title'] ?? 'Alerta de validade'),
                                                'message' => (string) ($alert['message'] ?? ''),
                                                'type' => 'validity_alert',
                                                'level' => (string) ($alert['level'] ?? 'info'),
                                                'date' => now()->format('d/m/Y H:i'),
                                                'data' => (array) ($alert['data'] ?? []),
                                            ];
                                        ?>
                                        <div class="px-2 py-2 border-b border-gray-100 bg-amber-50/40">
                                            <p class="text-sm font-semibold text-ideBlueDark flex items-center gap-2">
                                                <?php echo e($alert['title']); ?>

                                                <?php if(($alert['level'] ?? '') === 'critical'): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700">Crítico</span>
                                                <?php elseif(($alert['level'] ?? '') === 'warning'): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-700">Atenção</span>
                                                <?php endif; ?>
                                                <?php if(isset($alert['count'])): ?>
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-gray-200 text-gray-700"><?php echo e($alert['count']); ?></span>
                                                <?php endif; ?>
                                            </p>
                                            <p class="text-xs text-gray-700"><?php echo e($alert['message']); ?></p>
                                            <button type="button"
                                                    class="open-notification-detail mt-1 text-[11px] text-ideBlue hover:underline"
                                                    data-notification='<?php echo json_encode($validityDetail, 15, 512) ?>'>
                                                Ver detalhes
                                            </button>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>

                                    <div class="px-2 pt-2 pb-1 text-[11px] uppercase tracking-wide text-gray-500">Comunicados</div>
                                    <?php if(!empty($pharmacyComunicadoAtivo)): ?>
                                        <?php
                                            $comunicadoNotificacao = [
                                                'title' => (string) ($pharmacyComunicadoAtivo->titulo ?? 'Comunicado do sistema'),
                                                'message' => (string) ($pharmacyComunicadoAtivo->mensagem ?? ''),
                                                'type' => 'comunicado_sistema',
                                                'level' => 'new',
                                                'date' => optional($pharmacyComunicadoAtivo->created_at)->format('d/m/Y H:i'),
                                                'data' => [
                                                    'inicio' => optional($pharmacyComunicadoAtivo->inicio_em)->format('d/m/Y H:i') ?: 'Imediato',
                                                    'fim' => optional($pharmacyComunicadoAtivo->fim_em)->format('d/m/Y H:i') ?: 'Sem data final',
                                                ],
                                            ];
                                        ?>
                                        <div class="px-2 py-2 border-b border-gray-100 bg-amber-50/40">
                                            <p class="text-sm font-semibold text-ideBlueDark"><?php echo e($pharmacyComunicadoAtivo->titulo); ?></p>
                                            <p class="text-xs text-gray-700"><?php echo e($pharmacyComunicadoAtivo->mensagem); ?></p>
                                            <button type="button"
                                                    class="open-notification-detail mt-1 text-[11px] text-ideBlue hover:underline"
                                                    data-notification='<?php echo json_encode($comunicadoNotificacao, 15, 512) ?>'>
                                                Ver detalhes
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <p class="px-2 py-2 text-xs text-gray-500">Sem comunicados ativos.</p>
                                    <?php endif; ?>

                                    <?php
                                        $normalizarAcentuacao = function (?string $texto): string {
                                            $valor = (string) ($texto ?? '');
                                            if ($valor === '') {
                                                return '';
                                            }

                                            return strtr($valor, [
                                                'Ã¡' => 'á', 'Ãà' => 'à', 'Ãâ' => 'â', 'Ãã' => 'ã',
                                                'Ãä' => 'ä', 'ÃÁ' => 'Á', 'ÃÀ' => 'À', 'ÃÂ' => 'Â',
                                                'ÃÃ' => 'Ã', 'ÃÄ' => 'Ä', 'Ã©' => 'é', 'Ãª' => 'ê',
                                                'Ã¨' => 'è', 'Ãë' => 'ë', 'ÃÉ' => 'É', 'ÃÊ' => 'Ê',
                                                'ÃÈ' => 'È', 'ÃË' => 'Ë', 'Ãí' => 'í', 'Ãì' => 'ì',
                                                'Ãî' => 'î', 'Ãï' => 'ï', 'ÃÍ' => 'Í', 'ÃÌ' => 'Ì',
                                                'ÃÎ' => 'Î', 'ÃÏ' => 'Ï', 'Ã³' => 'ó', 'Ã²' => 'ò',
                                                'Ã´' => 'ô', 'Ãõ' => 'õ', 'Ãö' => 'ö', 'ÃÓ' => 'Ó',
                                                'ÃÒ' => 'Ò', 'ÃÔ' => 'Ô', 'ÃÕ' => 'Õ', 'ÃÖ' => 'Ö',
                                                'Ãº' => 'ú', 'Ãù' => 'ù', 'Ãû' => 'û', 'Ãü' => 'ü',
                                                'ÃÚ' => 'Ú', 'ÃÙ' => 'Ù', 'ÃÛ' => 'Û', 'ÃÜ' => 'Ü',
                                                'Ã§' => 'ç', 'ÃÇ' => 'Ç', 'Ã±' => 'ñ', 'ÃÑ' => 'Ñ',
                                                'Âº' => 'º', 'Âª' => 'ª', 'Â°' => '°', 'Â' => '',
                                            ]);
                                        };

                                        $notificationItems = ($pharmacyNewNotifications ?? collect())
                                            ->concat($pharmacyOldNotifications ?? collect())
                                            ->map(function ($notification) use ($normalizarAcentuacao) {
                                                return [
                                                    'title' => $normalizarAcentuacao((string) $notification->title),
                                                    'message' => $normalizarAcentuacao((string) $notification->message),
                                                    'type' => (string) $notification->type,
                                                    'level' => $notification->is_read ? 'read' : 'new',
                                                    'date' => optional($notification->is_read ? $notification->read_at : $notification->created_at)->format('d/m/Y H:i'),
                                                    'sort_at' => optional($notification->is_read ? $notification->read_at : $notification->created_at)->timestamp ?? 0,
                                                    'data' => $notification->data ?? [],
                                                    'is_read' => (bool) $notification->is_read,
                                                    'notification_id' => (int) $notification->id,
                                                ];
                                            });
                                        $newNotificationsOrdered = $notificationItems
                                            ->filter(fn ($notification) => ! ($notification['is_read'] ?? false))
                                            ->sortByDesc('sort_at')
                                            ->values();
                                        $orderedNotifications = $newNotificationsOrdered;
                                    ?>
                                    <div class="px-2 pt-2 pb-1 text-[11px] uppercase tracking-wide text-gray-500">Reservas</div>
                                    <?php if($orderedNotifications->isEmpty()): ?>
                                        <p class="px-2 py-2 text-xs text-gray-500">Sem notificações de reservas.</p>
                                    <?php else: ?>
                                        <?php $__currentLoopData = $orderedNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="px-2 py-2 border-b border-gray-100 <?php echo e(($notification['is_read'] ?? false) ? 'bg-gray-50' : 'bg-blue-50/40'); ?>" data-notification-item>
                                            <p class="text-sm font-semibold text-ideBlueDark"><?php echo e($notification['title'] ?? ''); ?></p>
                                            <p class="text-xs text-gray-700"><?php echo e($notification['message'] ?? ''); ?></p>
                                            <div class="mt-1 flex items-center justify-between">
                                                <span class="text-[11px] text-gray-500">
                                                    <?php echo e($notification['date'] ?? ''); ?>

                                                </span>
                                                <?php if(! ($notification['is_read'] ?? false) && ! empty($notification['notification_id'])): ?>
                                                    <form method="POST" action="<?php echo e(route('pharmacy.notifications.read', $notification['notification_id'])); ?>" class="js-mark-read-form">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit" class="text-[11px] text-ideBlue hover:underline">Marcar como lida</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-[11px] text-gray-500">Lida</span>
                                                <?php endif; ?>
                                            </div>
                                            <button type="button"
                                                    class="open-notification-detail mt-1 text-[11px] text-ideBlue hover:underline"
                                                    data-notification='<?php echo json_encode($notification, 15, 512) ?>'>
                                                Ver detalhes
                                            </button>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php elseif($papelNormalizado === 'admin'): ?>
                        <div class="relative">
                            <button type="button"
                                    id="navbarNotificationsToggle"
                                    class="relative w-10 h-10 rounded-full border border-[#d8e5f7] text-ideBlueDark flex items-center justify-center bg-white hover:bg-[#f4f8ff] transition"
                                    title="Notificações">
                                <i class="bi bi-bell text-lg"></i>
                                <?php if(($adminUnreadNotificationsCount ?? 0) > 0): ?>
                                    <span class="js-unread-badge absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[11px] leading-[18px] font-bold text-center">
                                        <?php echo e(($adminUnreadNotificationsCount ?? 0) > 99 ? '99+' : ($adminUnreadNotificationsCount ?? 0)); ?>

                                    </span>
                                <?php endif; ?>
                            </button>
                            <div id="navbarNotificationsMenu"
                                 class="hidden absolute right-0 top-12 w-80 bg-white border border-gray-200 rounded-xl shadow-xl p-2 z-40">
                                <div class="flex items-center justify-between px-2 py-2 border-b border-gray-100">
                                    <p class="font-semibold text-sm text-ideBlueDark">Notificações</p>
                                    <form method="POST" action="<?php echo e(route('admin.notifications.read_all')); ?>" class="js-mark-all-read-form">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-xs text-ideBlue hover:underline">Marcar todas como lidas</button>
                                    </form>
                                </div>
                                <?php
                                    $sanitizeAdminMessage = function (string $message): string {
                                        $blockedTokens = [
                                            'licen',
                                            'cnpj',
                                            'email',
                                            'telefone',
                                            'phone',
                                            'endereco',
                                            'endereço',
                                            'latitude',
                                            'longitude',
                                            'coordenada',
                                        ];

                                        $chunks = preg_split('/\s*(?:\||;)\s*/u', $message) ?: [];
                                        $cleaned = array_values(array_filter($chunks, function ($chunk) use ($blockedTokens) {
                                            $chunk = trim((string) $chunk);
                                            if ($chunk === '') {
                                                return false;
                                            }

                                            $normalized = mb_strtolower($chunk, 'UTF-8');
                                            foreach ($blockedTokens as $token) {
                                                if (str_contains($normalized, $token)) {
                                                    return false;
                                                }
                                            }

                                            return true;
                                        }));

                                        return empty($cleaned)
                                            ? 'Atualização administrativa disponível.'
                                            : implode(' | ', $cleaned);
                                    };
                                    $normalizarAcentuacao = function (?string $texto): string {
                                        $valor = (string) ($texto ?? '');
                                        if ($valor === '') {
                                            return '';
                                        }

                                        return strtr($valor, [
                                            'Ã¡' => 'á', 'Ãà' => 'à', 'Ãâ' => 'â', 'Ãã' => 'ã',
                                            'Ãä' => 'ä', 'ÃÁ' => 'Á', 'ÃÀ' => 'À', 'ÃÂ' => 'Â',
                                            'ÃÃ' => 'Ã', 'ÃÄ' => 'Ä', 'Ã©' => 'é', 'Ãª' => 'ê',
                                            'Ã¨' => 'è', 'Ãë' => 'ë', 'ÃÉ' => 'É', 'ÃÊ' => 'Ê',
                                            'ÃÈ' => 'È', 'ÃË' => 'Ë', 'Ãí' => 'í', 'Ãì' => 'ì',
                                            'Ãî' => 'î', 'Ãï' => 'ï', 'ÃÍ' => 'Í', 'ÃÌ' => 'Ì',
                                            'ÃÎ' => 'Î', 'ÃÏ' => 'Ï', 'Ã³' => 'ó', 'Ã²' => 'ò',
                                            'Ã´' => 'ô', 'Ãõ' => 'õ', 'Ãö' => 'ö', 'ÃÓ' => 'Ó',
                                            'ÃÒ' => 'Ò', 'ÃÔ' => 'Ô', 'ÃÕ' => 'Õ', 'ÃÖ' => 'Ö',
                                            'Ãº' => 'ú', 'Ãù' => 'ù', 'Ãû' => 'û', 'Ãü' => 'ü',
                                            'ÃÚ' => 'Ú', 'ÃÙ' => 'Ù', 'ÃÛ' => 'Û', 'ÃÜ' => 'Ü',
                                            'Ã§' => 'ç', 'ÃÇ' => 'Ç', 'Ã±' => 'ñ', 'ÃÑ' => 'Ñ',
                                            'Âº' => 'º', 'Âª' => 'ª', 'Â°' => '°', 'Â' => '',
                                        ]);
                                    };

                                    $adminNotificationItems = ($adminNewNotifications ?? collect())
                                        ->concat($adminOldNotifications ?? collect())
                                        ->map(function ($notification) use ($sanitizeAdminMessage, $normalizarAcentuacao) {
                                            return [
                                                'title' => $normalizarAcentuacao((string) $notification->title),
                                                'message' => $normalizarAcentuacao($sanitizeAdminMessage((string) $notification->message)),
                                                'date' => optional($notification->is_read ? $notification->read_at : $notification->created_at)->format('d/m/Y H:i'),
                                                'sort_at' => optional($notification->is_read ? $notification->read_at : $notification->created_at)->timestamp ?? 0,
                                                'is_read' => (bool) $notification->is_read,
                                                'notification_id' => (int) $notification->id,
                                            ];
                                        })
                                        ->filter(fn ($notification) => ! ($notification['is_read'] ?? false))
                                        ->sortByDesc('sort_at')
                                        ->values();
                                ?>
                                <div class="max-h-80 overflow-auto">
                                    <?php if($adminNotificationItems->isEmpty()): ?>
                                        <p class="px-2 py-2 text-xs text-gray-500">Sem notificações.</p>
                                    <?php else: ?>
                                        <?php $__currentLoopData = $adminNotificationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="px-2 py-2 border-b border-gray-100 bg-blue-50/40" data-notification-item>
                                                <p class="text-sm font-semibold text-ideBlueDark"><?php echo e($notification['title'] ?? ''); ?></p>
                                                <p class="text-xs text-gray-700"><?php echo e($notification['message'] ?? ''); ?></p>
                                                <div class="mt-1 flex items-center justify-between">
                                                    <span class="text-[11px] text-gray-500"><?php echo e($notification['date'] ?? ''); ?></span>
                                                    <?php if(! empty($notification['notification_id'])): ?>
                                                        <form method="POST" action="<?php echo e(route('admin.notifications.read', $notification['notification_id'])); ?>" class="js-mark-read-form">
                                                            <?php echo csrf_field(); ?>
                                                            <button type="submit" class="text-[11px] text-ideBlue hover:underline">Marcar como lida</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="relative">
                        <?php
                            $avatarUrl = !empty($usuarioAutenticado->avatar_path)
                                ? \Illuminate\Support\Facades\Storage::url($usuarioAutenticado->avatar_path)
                                : null;
                        ?>
                        <button type="button"
                                id="navbarProfileMenuToggle"
                                class="w-10 h-10 rounded-full bg-ideBlueDark text-white flex items-center justify-center font-bold">
                            <?php if($avatarUrl): ?>
                                <img src="<?php echo e($avatarUrl); ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                            <?php else: ?>
                                <?php echo e(strtoupper(substr((string) $usuarioAutenticado->name, 0, 1))); ?>

                            <?php endif; ?>
                        </button>
                        <div id="navbarProfileMenu"
                             class="hidden absolute right-0 top-12 w-64 bg-white border border-gray-200 rounded-xl shadow-xl p-2 z-40">
                            <?php if($papelNormalizado === 'admin'): ?>
                                <a href="<?php echo e(route('admin.profile')); ?>"
                                   class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                    </svg>
                                    Perfil
                                </a>
                                <a href="<?php echo e(route('admin.settings')); ?>"
                                   class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                        <path fill-rule="evenodd" d="M11.49 3.17a.75.75 0 011.02 0l1.082.99a1.5 1.5 0 001.68.263l1.387-.623a.75.75 0 01.96.335l.75 1.299a1.5 1.5 0 001.35.75h.918a.75.75 0 01.75.75v1.5a1.5 1.5 0 00.75 1.299l1.299.75a.75.75 0 01.335.96l-.623 1.387a1.5 1.5 0 00.263 1.68l.99 1.082a.75.75 0 010 1.02l-.99 1.082a1.5 1.5 0 00-.263 1.68l.623 1.387a.75.75 0 01-.335.96l-1.299.75a1.5 1.5 0 00-.75 1.299v1.5a.75.75 0 01-.75.75h-.918a1.5 1.5 0 00-1.35.75l-.75 1.299a.75.75 0 01-.96.335l-1.387-.623a1.5 1.5 0 00-1.68.263l-1.082.99a.75.75 0 01-1.02 0l-1.082-.99a1.5 1.5 0 00-1.68-.263l-1.387.623a.75.75 0 01-.96-.335l-.75-1.299a1.5 1.5 0 00-1.35-.75h-.918a.75.75 0 01-.75-.75v-1.5a1.5 1.5 0 00-.75-1.299l-1.299-.75a.75.75 0 01-.335-.96l.623-1.387a1.5 1.5 0 00-.263-1.68l-.99-1.082a.75.75 0 010-1.02l.99-1.082a1.5 1.5 0 00.263-1.68l-.623-1.387a.75.75 0 01.335-.96l1.299-.75a1.5 1.5 0 00.75-1.299v-1.5a.75.75 0 01.75-.75h.918a1.5 1.5 0 001.35-.75l.75-1.299a.75.75 0 01.96-.335l1.387.623a1.5 1.5 0 001.68-.263l1.082-.99zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd" />
                                    </svg>
                                    Configurar o sistema
                                </a>
                            <?php else: ?>
                                <?php if($papelNormalizado === 'pharmacy'): ?>
                                    <a href="<?php echo e(route('pharmacy.profile')); ?>"
                                       class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                        </svg>
                                        Perfil da Farmácia
                                    </a>
                                    <a href="<?php echo e(route('pharmacy.settings')); ?>"
                                       class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                            <path fill-rule="evenodd" d="M11.49 3.17a.75.75 0 011.02 0l1.082.99a1.5 1.5 0 001.68.263l1.387-.623a.75.75 0 01.96.335l.75 1.299a1.5 1.5 0 001.35.75h.918a.75.75 0 01.75.75v1.5a1.5 1.5 0 00.75 1.299l1.299.75a.75.75 0 01.335.96l-.623 1.387a1.5 1.5 0 00.263 1.68l.99 1.082a.75.75 0 010 1.02l-.99 1.082a1.5 1.5 0 00-.263 1.68l.623 1.387a.75.75 0 01-.335.96l-1.299.75a1.5 1.5 0 00-.75 1.299v1.5a.75.75 0 01-.75.75h-.918a1.5 1.5 0 00-1.35.75l-.75 1.299a.75.75 0 01-.96.335l-1.387-.623a1.5 1.5 0 00-1.68.263l-1.082.99a.75.75 0 01-1.02 0l-1.082-.99a1.5 1.5 0 00-1.68-.263l-1.387.623a.75.75 0 01-.96-.335l-.75-1.299a1.5 1.5 0 00-1.35-.75h-.918a.75.75 0 01-.75-.75v-1.5a1.5 1.5 0 00-.75-1.299l-1.299-.75a.75.75 0 01-.335-.96l.623-1.387a1.5 1.5 0 00-.263-1.68l-.99-1.082a.75.75 0 010-1.02l.99-1.082a1.5 1.5 0 00.263-1.68l-.623-1.387a.75.75 0 01.335-.96l1.299-.75a1.5 1.5 0 00.75-1.299v-1.5a.75.75 0 01.75-.75h.918a1.5 1.5 0 001.35-.75l.75-1.299a.75.75 0 01.96-.335l1.387.623a1.5 1.5 0 001.68-.263l1.082-.99zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd" />
                                        </svg>
                                        Configurar o sistema
                                    </a>
                                <?php elseif($papelNormalizado === 'patient'): ?>
                                    <a href="<?php echo e(route('patient.profile')); ?>"
                                       class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                        </svg>
                                        Perfil
                                    </a>
                                    <a href="<?php echo e(route('patient.settings')); ?>"
                                       class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                            <path fill-rule="evenodd" d="M11.49 3.17a.75.75 0 011.02 0l1.082.99a1.5 1.5 0 001.68.263l1.387-.623a.75.75 0 01.96.335l.75 1.299a1.5 1.5 0 001.35.75h.918a.75.75 0 01.75.75v1.5a1.5 1.5 0 00.75 1.299l1.299.75a.75.75 0 01.335.96l-.623 1.387a1.5 1.5 0 00.263 1.68l.99 1.082a.75.75 0 010 1.02l-.99 1.082a1.5 1.5 0 00-.263 1.68l.623 1.387a.75.75 0 01-.335.96l-1.299.75a1.5 1.5 0 00-.75 1.299v1.5a.75.75 0 01-.75.75h-.918a1.5 1.5 0 00-1.35.75l-.75 1.299a.75.75 0 01-.96.335l-1.387-.623a1.5 1.5 0 00-1.68.263l-1.082.99a.75.75 0 01-1.02 0l-1.082-.99a1.5 1.5 0 00-1.68-.263l-1.387.623a.75.75 0 01-.96-.335l-.75-1.299a1.5 1.5 0 00-1.35-.75h-.918a.75.75 0 01-.75-.75v-1.5a1.5 1.5 0 00-.75-1.299l-1.299-.75a.75.75 0 01-.335-.96l.623-1.387a1.5 1.5 0 00-.263-1.68l-.99-1.082a.75.75 0 010-1.02l.99-1.082a1.5 1.5 0 00.263-1.68l-.623-1.387a.75.75 0 01.335-.96l1.299-.75a1.5 1.5 0 00.75-1.299v-1.5a.75.75 0 01.75-.75h.918a1.5 1.5 0 001.35-.75l.75-1.299a.75.75 0 01.96-.335l1.387.623a1.5 1.5 0 001.68-.263l1.082-.99zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd" />
                                        </svg>
                                        Configurações
                                    </a>
                                    <a href="<?php echo e(route('patient.dashboard')); ?>#patient-reservations"
                                       class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-gray-50 text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-500">
                                            <path fill-rule="evenodd" d="M3.75 4.5A2.25 2.25 0 016 2.25h9A2.25 2.25 0 0117.25 4.5v1.189a3 3 0 014.5 2.604v8.207A3 3 0 0118.75 19.5h-1.5v.75A2.25 2.25 0 0115 22.5H6A2.25 2.25 0 013.75 20.25V4.5zm13.5 13.5h1.5a1.5 1.5 0 001.5-1.5V8.293a1.5 1.5 0 00-3 0V18zM6 3.75a.75.75 0 00-.75.75v15.75A.75.75 0 006 21h9a.75.75 0 00.75-.75V4.5a.75.75 0 00-.75-.75H6zm2.25 4.5a.75.75 0 000 1.5h4.5a.75.75 0 000-1.5h-4.5zm0 3a.75.75 0 000 1.5h4.5a.75.75 0 000-1.5h-4.5z" clip-rule="evenodd" />
                                        </svg>
                                        Minhas reservas
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                        class="w-full inline-flex items-center gap-2 text-left px-3 py-2 rounded-lg hover:bg-red-50 text-red-600 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                        <path fill-rule="evenodd" d="M7.5 3.75A2.25 2.25 0 005.25 6v12a2.25 2.25 0 002.25 2.25h5.25a.75.75 0 000-1.5H7.5A.75.75 0 016.75 18V6c0-.414.336-.75.75-.75h5.25a.75.75 0 000-1.5H7.5z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M12.22 8.22a.75.75 0 011.06 0l3 3a.75.75 0 010 1.06l-3 3a.75.75 0 11-1.06-1.06l1.72-1.72H9a.75.75 0 010-1.5h4.94l-1.72-1.72a.75.75 0 010-1.06z" clip-rule="evenodd" />
                                    </svg>
                                    Terminar sessão
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="border border-red-400 text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition">
                            Terminar sessão
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            </div>
        </div>
    </div>

</header>
<?php endif; ?>

<main class="max-w-7xl mx-auto px-4 py-6 lg:py-10">
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-4 rounded-xl mb-6">
            <strong class="font-semibold">Verifique os campos informados:</strong>
            <ul class="mt-2 list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<?php if(! $hideLayoutChrome && ! $hideFooter): ?>
<footer class="mt-16 bg-gradient-to-r from-[#08152f] to-[#0b1f43] text-white border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 py-12 grid lg:grid-cols-5 gap-10">
        <div class="lg:col-span-1">
            <div class="text-4xl font-extrabold tracking-wide mb-3">
                <span class="text-ideYellow">IDe</span><span>FaRm</span>
            </div>
            <p class="text-white/70 leading-relaxed mb-5">
                Encontre medicamentos em Moçambique, com informação de estoque e localização em tempo real.
            </p>
            <div class="flex gap-2">
                <a href="#" class="w-10 h-10 rounded-lg bg-white/10 hover:bg-ideYellow hover:text-ideBlueDark transition flex items-center justify-center">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="#" class="w-10 h-10 rounded-lg bg-white/10 hover:bg-ideYellow hover:text-ideBlueDark transition flex items-center justify-center">
                    <i class="bi bi-whatsapp"></i>
                </a>
                <a href="#" class="w-10 h-10 rounded-lg bg-white/10 hover:bg-ideYellow hover:text-ideBlueDark transition flex items-center justify-center">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="#" class="w-10 h-10 rounded-lg bg-white/10 hover:bg-ideYellow hover:text-ideBlueDark transition flex items-center justify-center">
                    <i class="bi bi-youtube"></i>
                </a>
            </div>
        </div>

        <div>
            <h4 class="font-bold text-xl mb-4">Paginas</h4>
            <ul class="space-y-2 text-white/80">
                <li><a class="hover:text-white" href="<?php echo e(route('about')); ?>">Sobre nós</a></li>
               
                <li><a class="hover:text-white" href="<?php echo e(route('privacy')); ?>">Política de Privacidade</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('terms')); ?>">Termos e Condições</a></li>
               
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-xl mb-4">Vendedor</h4>
            <ul class="space-y-2 text-white/80">
                <li><a class="hover:text-white" href="<?php echo e(route('seller.rules')); ?>">Regras para Vendedores</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('seller.shipping')); ?>">Política de Envios e Devolucoes</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('seller.help')); ?>">Ajuda para Lojistas</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-xl mb-4">Centro de Ajuda</h4>
            <ul class="space-y-2 text-white/80">
                <li><a class="hover:text-white" href="<?php echo e(route('help.faq')); ?>">Perguntas frequentes (FAQ)</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('help.tracking')); ?>">Rastreamento da reserva</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('help.cancellations')); ?>">Cancelamentos e trocas</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('help.security')); ?>">Segurança e privacidade</a></li>
                <li><a class="hover:text-white" href="<?php echo e(route('help.disputes')); ?>">Resolução de conflitos</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-xl mb-4">Contactos</h4>
            <ul class="space-y-3 text-white/80">
                <li class="flex items-center gap-3">
                    <span class="inline-flex w-5 justify-center shrink-0"><i class="bi bi-telephone-fill"></i></span>
                    <a class="hover:text-white leading-relaxed" href="<?php echo e(route('contact')); ?>">(+258) 85 200 4000/ 86 400 0004</a>
                </li>
                <li class="flex items-center gap-3">
                    <span class="inline-flex w-5 justify-center shrink-0"><i class="bi bi-envelope-fill"></i></span>
                    <a class="hover:text-white leading-relaxed" href="<?php echo e(route('contact')); ?>">informacoes@idecommz.com/ idecommz@gmail.com</a>
                </li>
                <li class="flex items-center gap-3">
                    <span class="inline-flex w-5 justify-center shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                    <a class="hover:text-white leading-relaxed" href="<?php echo e(route('contact')); ?>">Beira, Sofala, Moçambique</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-white/65 text-sm">2026 © IdeFarm. Todos direitos reservados.</p>
            <div class="flex items-center gap-4 text-white/80">
                <img src="<?php echo e(asset('imagens/payment_methods_footer.png')); ?>"
                     alt="Métodos de pagamento"
                     class="h-7 w-auto object-contain">
                
            </div>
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
<?php echo json_encode(
    ($pharmacyNewNotifications ?? collect())
        ->where('type', 'new_reservation')
        ->take(1)
        ->map(fn ($notification) => [
            'id' => (int) $notification->id,
            'title' => (string) $notification->title,
            'message' => (string) $notification->message,
        ])
        ->values()
        ->all(),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
); ?>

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
    AOS.init({ duration: 700, once: true });

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const navbarThemeToggleForm = document.getElementById('navbarThemeToggleForm');
    const navbarThemeToggleButton = document.getElementById('navbarThemeToggleButton');
    const navbarThemeToggleIcon = document.getElementById('navbarThemeToggleIcon');
    const navbarProfileMenuToggle = document.getElementById('navbarProfileMenuToggle');
    const navbarProfileMenu = document.getElementById('navbarProfileMenu');
    const navbarNotificationsToggle = document.getElementById('navbarNotificationsToggle');
    const navbarNotificationsMenu = document.getElementById('navbarNotificationsMenu');
    const notificationDetailsModal = document.getElementById('notificationDetailsModal');
    const closeNotificationDetailsModal = document.getElementById('closeNotificationDetailsModal');
    const notificationDetailsCard = document.getElementById('notificationDetailsCard');
    const notificationDetailsTitle = document.getElementById('notificationDetailsTitle');
    const notificationDetailsMessage = document.getElementById('notificationDetailsMessage');
    const notificationDetailsType = document.getElementById('notificationDetailsType');
    const notificationDetailsDaté = document.getElementById('notificationDetailsDaté');
    const notificationDetailsBadges = document.getElementById('notificationDetailsBadges');
    const notificationDetailsDataList = document.getElementById('notificationDetailsDataList');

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
                navbarThemeToggleIcon.className = darkMode
                    ? 'bi bi-moon-stars-fill text-base'
                    : 'bi bi-brightness-high-fill text-base';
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
    document.addEventListener('click', (event) => {
        if (!navbarProfileMenu || !navbarProfileMenuToggle) return;
        if (!navbarProfileMenu.contains(event.target) && !navbarProfileMenuToggle.contains(event.target)) {
            navbarProfileMenu.classList.add('hidden');
        }
        if (navbarNotificationsMenu && navbarNotificationsToggle) {
            if (!navbarNotificationsMenu.contains(event.target) && !navbarNotificationsToggle.contains(event.target)) {
                navbarNotificationsMenu.classList.add('hidden');
            }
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

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\layouts\app.blade.php ENDPATH**/ ?>