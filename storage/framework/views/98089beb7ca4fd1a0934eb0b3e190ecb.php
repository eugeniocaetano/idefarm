

<?php $__env->startSection('title', 'IdeFarm | Painel da Farmácia'); ?>

<?php $__env->startPush('head'); ?>
    <?php echo $__env->make('pharmacy.partials.paper-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $visibleCount = $medicines->where('pivot.ativo', true)->count();
    $stockSum = $medicines->sum(fn ($m) => (int) $m->pivot->estoque);
    $avgPrice = $medicines->count() ? $medicines->avg(fn ($m) => (float) $m->pivot->preco) : 0;
    $reservationsCount = $reservas->count();
?>

<div class="space-y-6">
            <?php if(!empty($comunicadoAtivo)): ?>
                <div id="pharmacySystemComunicadoCard"
                     class="paper-card paper-alert p-4"
                     data-aos="fade-up"
                     data-comunicado-id="<?php echo e((int) ($comunicadoAtivo->id ?? 0)); ?>">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-xs uppercase tracking-wide font-semibold text-amber-700">Comunicado do sistema</p>
                        <button type="button"
                                id="pharmacyCloseComunicadoCard"
                                class="text-xs font-semibold text-amber-700 hover:text-amber-900"
                                title="Remover da tela">
                            Remover
                        </button>
                    </div>
                    <p class="text-base font-bold text-amber-900 mt-1"><?php echo e($comunicadoAtivo->titulo); ?></p>
                    <p class="text-sm text-amber-800 mt-1"><?php echo e($comunicadoAtivo->mensagem); ?></p>
                </div>
            <?php endif; ?>

            <div class="paper-card paper-hero" data-aos="fade-up">
                <div>
                    <p class="text-xs uppercase tracking-widest text-amber-600 font-semibold">Farmácia</p>
                    <h2><?php echo e($pharmacy->nome); ?></h2>
                    <p class="text-sm text-gray-500"><?php echo e($pharmacy->endereco ?: $pharmacy->address); ?></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="<?php echo e(route('pharmacy.medicines.create')); ?>" class="paper-btn primary">
                        <i class="bi bi-plus-lg"></i>
                        Novo fármaco
                    </a>
                    <a href="<?php echo e(route('pharmacy.catalog')); ?>" class="paper-btn">
                        <i class="bi bi-box-seam"></i>
                        Gerir catálogo
                    </a>
                </div>
            </div>

            <div class="paper-stats" data-aos="fade-up">
                <div class="paper-stat">
                    <div class="paper-stat-icon" style="background:#F2A93B;">
                        <i class="bi bi-eye"></i>
                    </div>
                    <div>
                        <div class="paper-stat-label">Visíveis na pesquisa</div>
                        <div class="paper-stat-value"><?php echo e($visibleCount); ?></div>
                    </div>
                </div>
                <div class="paper-stat">
                    <div class="paper-stat-icon" style="background:#0B2E5B;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="paper-stat-label">Estoque total</div>
                        <div class="paper-stat-value"><?php echo e($stockSum); ?></div>
                    </div>
                </div>
                <div class="paper-stat">
                    <div class="paper-stat-icon" style="background:#26D48C;">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                    <div>
                        <div class="paper-stat-label">Preço médio</div>
                        <div class="paper-stat-value">MZN <?php echo e(number_format($avgPrice, 2, ',', '.')); ?></div>
                    </div>
                </div>
                <div class="paper-stat">
                    <div class="paper-stat-icon" style="background:#E1554B;">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div>
                        <div class="paper-stat-label">Reservas recebidas</div>
                        <div class="paper-stat-value"><?php echo e($reservationsCount); ?></div>
                    </div>
                </div>
            </div>

            <section id="pharm-overview" class="pharmacy-pane paper-card paper-pane" data-aos="fade-up">
                <h2 class="paper-section-title">Distribuição de estoque</h2>
                <canvas id="stockChart" height="110"></canvas>
                <div id="stockChartLegend" class="mt-4 grid sm:grid-cols-2 gap-2 text-sm"></div>
            </section>


</div>

<div id="pharmacyProfileModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-4">Alterar dados do perfil</h3>
        <form method="POST" action="<?php echo e(route('pharmacy.profile.update')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-semibold mb-1">Nome do gestor</label>
                <input name="name" type="text" value="<?php echo e(old('name', auth()->user()->name)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input name="email" type="email" value="<?php echo e(old('email', auth()->user()->email)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Telefone</label>
                <input name="phone" type="text" value="<?php echo e(old('phone', auth()->user()->phone ?: $pharmacy->phone)); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nome da farmácia</label>
                <input name="nome" type="text" value="<?php echo e(old('nome', $pharmacy->nome)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Número da licença</label>
                <input name="numero_licenca" type="text" value="<?php echo e(old('numero_licenca', $pharmacy->numero_licenca ?: $pharmacy->cnpj)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Endereço</label>
                <input name="endereco" type="text" value="<?php echo e(old('endereco', $pharmacy->endereco ?: $pharmacy->address)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Cidade</label>
                <input name="cidade" type="text" value="<?php echo e(old('cidade', $pharmacy->cidade)); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Província</label>
                <input name="provincia" type="text" value="<?php echo e(old('provincia', $pharmacy->provincia)); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Horario de funcionamento</label>
                <input name="horario_funcionamento" type="text" value="<?php echo e(old('horario_funcionamento', $pharmacy->horario_funcionamento)); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
                <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" id="pharmacyProfile24h" name="atendimento_24h" value="1"
                           <?php if(old('atendimento_24h', strtolower((string) ($pharmacy->horario_funcionamento ?? '')) === '24h')): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    Atendimento 24h (dia todo)
                </label>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Exibição na busca</label>
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="mostrar_estoque_busca" value="1"
                           <?php if(old('mostrar_estoque_busca', $pharmacy->mostrar_estoque_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    Mostrar quantidade de estoque para pacientes
                </label>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nova senha</label>
                <input name="password" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Confirmar nova senha</label>
                <input name="password_confirmation" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div class="md:col-span-2 flex justify-end gap-2 mt-2">
                <button type="button" id="closePharmacyProfileModal"
                        class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<div id="pickupQrScannerModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">Ler QR Code</h3>
        <p class="text-sm text-gray-600 mb-4">Aponte a câmera para o QR do paciente para preencher o código automaticamente.</p>
        <div id="pickupQrScannerReader" class="rounded-lg overflow-hidden border border-gray-200 bg-gray-50"></div>
        <p id="pickupQrScannerError" class="text-xs text-red-600 mt-3 hidden"></p>
        <div class="mt-5 flex justify-end">
            <button type="button" id="closePickupQrScannerModal"
                    class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                Fechar
            </button>
        </div>
    </div>
</div>

<div id="expiredMedicineVisibilityModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">Ação não permitida</h3>
        <p class="text-sm text-gray-700">Fármaco vencido não pode ser exibido na busca.</p>
        <div class="mt-5 flex justify-end">
            <button type="button" id="closeExpiredMedicineVisibilityModal"
                    class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                Fechar
            </button>
        </div>
    </div>
</div>

<div id="pharmacySystemModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-4">Configurar notificações</h3>
        <form method="POST" action="<?php echo e(route('pharmacy.settings.update')); ?>">
            <?php echo csrf_field(); ?>
            <div class="space-y-3 mb-5">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencidos" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencidos']) ? 'checked' : ''); ?>

                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar produtos vencidos</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencimento_proximo" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencimento_proximo']) ? 'checked' : ''); ?>

                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar vencimento em até 30 dias</span>
                </label>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" id="closePharmacySystemModal"
                        class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script data-ajax-exec src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script id="pharmacy-stock-chart-data" type="application/json">
<?php echo json_encode([
    'labels' => $medicines->map(function ($m) {
        $today = now()->startOfDay();
        $nome = (string) ($m->nome ?: $m->name);
        $nomeLimpo = preg_replace('/\s*\((?:Lote\s*Teste\s*)?(?:Vencido|Vence (?:em|dentro de) 30 dias)\)\s*$/iu', '', $nome) ?: $nome;

        if ($m->data_validade && $m->data_validade->lt($today)) {
            return "{$nomeLimpo} (Vencido)";
        }
        if ($m->data_validade && $m->data_validade->gte($today) && $m->data_validade->lte($today->copy()->addDays(30))) {
            return "{$nomeLimpo} (Vence dentro de 30 dias)";
        }

        return $nomeLimpo;
    })->take(8)->values(),
    'data' => $medicines->map(fn ($m) => (int) $m->pivot->estoque)->take(8)->values(),
    'statuses' => $medicines->map(function ($m) {
        $today = now()->startOfDay();
        if ($m->data_validade && $m->data_validade->lt($today)) {
            return 'expired';
        }
        if ($m->data_validade && $m->data_validade->gte($today) && $m->data_validade->lte($today->copy()->addDays(30))) {
            return 'expiring_soon';
        }

        return 'normal';
    })->take(8)->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script data-ajax-exec>
    (function () {

        const stockCtx = document.getElementById('stockChart');
        const stockLegend = document.getElementById('stockChartLegend');
        if (stockCtx) {
            const colorByStatus = {
                normal: '#168f44',
                expiring_soon: '#F59E0B',
                expired: '#DC2626',
            };
            const textColorByStatus = {
                normal: 'text-ideBlueDark',
                expiring_soon: 'text-amber-500',
                expired: 'text-red-600',
            };

            let stockChartData = { labels: [], data: [], statuses: [] };
            try {
                stockChartData = JSON.parse(
                    document.getElementById('pharmacy-stock-chart-data')?.textContent || '{"labels":[],"data":[],"statuses":[]}'
                );
            } catch (error) {
                console.error('Falha ao ler dados do gráfico de estoque.', error);
            }

            const labels = Array.isArray(stockChartData.labels) ? stockChartData.labels : [];
            const values = Array.isArray(stockChartData.data) ? stockChartData.data : [];
            const statuses = Array.isArray(stockChartData.statuses) ? stockChartData.statuses : [];
            const barColors = statuses.map((status) => colorByStatus[status] || colorByStatus.normal);

            if (typeof window.Chart === 'function' && labels.length > 0) {
                new window.Chart(stockCtx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Estoque',
                            data: values,
                            backgroundColor: barColors
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true },
                            x: {
                                ticks: {
                                    color: (context) => {
                                        const status = statuses?.[context.index] || 'normal';
                                        return colorByStatus[status] || colorByStatus.normal;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            if (stockLegend) {
                stockLegend.innerHTML = '';
                if (labels.length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'rounded-md border border-dashed border-gray-300 bg-gray-50 px-3 py-2 text-gray-600';
                    emptyState.textContent = 'Sem itens de estoque para exibir no gráfico.';
                    stockLegend.appendChild(emptyState);
                } else {
                    labels.forEach((label, index) => {
                        const status = statuses?.[index] || 'normal';
                        const item = document.createElement('div');
                        item.className = `rounded-md border border-gray-200 bg-gray-50 px-3 py-2 ${textColorByStatus[status] || textColorByStatus.normal}`;
                        item.textContent = label;
                        stockLegend.appendChild(item);
                    });
                }
            }
        }

        const profileModal = document.getElementById('pharmacyProfileModal');
        const systemModal = document.getElementById('pharmacySystemModal');
        const comunicadoCard = document.getElementById('pharmacySystemComunicadoCard');
        const fecharComunicadoCardBtn = document.getElementById('pharmacyCloseComunicadoCard');
        const expiredMedicineVisibilityModal = document.getElementById('expiredMedicineVisibilityModal');
        const closeExpiredMedicineVisibilityModal = document.getElementById('closeExpiredMedicineVisibilityModal');
        const pharmacyProfile24h = document.getElementById('pharmacyProfile24h');
        const pharmacyProfileSchedule = profileModal?.querySelector('input[name="horario_funcionamento"]');
        const pickupQrScannerModal = document.getElementById('pickupQrScannerModal');
        const closePickupQrScannerModal = document.getElementById('closePickupQrScannerModal');
        const pickupQrScannerError = document.getElementById('pickupQrScannerError');
        const pickupQrReaderElementId = 'pickupQrScannerReader';
        let pickupQrScanner = null;
        let pickupQrTargetInput = null;
        let pickupQrScannerRunning = false;

        const comunicadoDispensadoKey = 'pharmacy_comunicado_dispensado_id';
        if (comunicadoCard) {
            const comunicadoId = String(comunicadoCard.dataset.comunicadoId || '');
            const comunicadoDispensado = localStorage.getItem(comunicadoDispensadoKey);
            if (comunicadoId !== '' && comunicadoDispensado === comunicadoId) {
                comunicadoCard.classList.add('hidden');
            }

            fecharComunicadoCardBtn?.addEventListener('click', () => {
                if (comunicadoId !== '') {
                    localStorage.setItem(comunicadoDispensadoKey, comunicadoId);
                }
                comunicadoCard.classList.add('hidden');
            });
        }

        document.querySelectorAll('[data-expired-visibility-trigger="1"]').forEach((button) => {
            button.addEventListener('click', () => {
                expiredMedicineVisibilityModal?.classList.remove('hidden');
                expiredMedicineVisibilityModal?.classList.add('flex');
            });
        });
        closeExpiredMedicineVisibilityModal?.addEventListener('click', () => {
            expiredMedicineVisibilityModal.classList.add('hidden');
            expiredMedicineVisibilityModal.classList.remove('flex');
        });
        expiredMedicineVisibilityModal?.addEventListener('click', (event) => {
            if (event.target === expiredMedicineVisibilityModal) {
                expiredMedicineVisibilityModal.classList.add('hidden');
                expiredMedicineVisibilityModal.classList.remove('flex');
            }
        });

        document.getElementById('openAdminProfileModal')?.addEventListener('click', () => {
            document.getElementById('navbarProfileMenu')?.classList.add('hidden');
            profileModal?.classList.remove('hidden');
            profileModal?.classList.add('flex');
        });
        document.getElementById('closePharmacyProfileModal')?.addEventListener('click', () => {
            profileModal?.classList.add('hidden');
        });

        pharmacyProfile24h?.addEventListener('change', () => {
            if (!pharmacyProfileSchedule) return;
            if (pharmacyProfile24h.checked) {
                pharmacyProfileSchedule.value = '24h';
                pharmacyProfileSchedule.readOnly = true;
            } else {
                pharmacyProfileSchedule.readOnly = false;
                if (pharmacyProfileSchedule.value.trim().toLowerCase() === '24h') {
                    pharmacyProfileSchedule.value = '08:00 - 20:00';
                }
            }
        });
        if (pharmacyProfile24h?.checked && pharmacyProfileSchedule) {
            pharmacyProfileSchedule.value = '24h';
            pharmacyProfileSchedule.readOnly = true;
        }

        document.getElementById('openAdminSystemModal')?.addEventListener('click', () => {
            document.getElementById('navbarProfileMenu')?.classList.add('hidden');
            systemModal?.classList.remove('hidden');
            systemModal?.classList.add('flex');
        });
        document.getElementById('closePharmacySystemModal')?.addEventListener('click', () => {
            systemModal?.classList.add('hidden');
        });

        const normalizePickupCode = (value) => String(value || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase();
        const showPickupQrError = (message) => {
            if (!pickupQrScannerError) return;
            if (!message) {
                pickupQrScannerError.textContent = '';
                pickupQrScannerError.classList.add('hidden');
                return;
            }

            pickupQrScannerError.textContent = message;
            pickupQrScannerError.classList.remove('hidden');
        };
        const stopPickupQrScanner = async () => {
            if (!pickupQrScanner) return;
            if (pickupQrScannerRunning) {
                try {
                    await pickupQrScanner.stop();
                } catch (error) {
                    console.error(error);
                }
            }
            try {
                await pickupQrScanner.clear();
            } catch (error) {
                console.error(error);
            }
            pickupQrScanner = null;
            pickupQrScannerRunning = false;
        };
        const closePickupQrModal = async () => {
            await stopPickupQrScanner();
            pickupQrTargetInput = null;
            pickupQrScannerModal?.classList.add('hidden');
            pickupQrScannerModal?.classList.remove('flex');
            showPickupQrError('');
        };
        const startPickupQrScanner = async () => {
            if (!pickupQrTargetInput) return;
            if (typeof window.Html5Qrcode === 'undefined') {
                showPickupQrError('Leitor de QR indisponível no momento. Recarregue a página e tente novamente.');
                return;
            }

            showPickupQrError('');
            pickupQrScanner = new Html5Qrcode(pickupQrReaderElementId);

            try {
                await pickupQrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    async (decodedText) => {
                        const normalized = normalizePickupCode(decodedText);
                        if (!normalized) return;
                        pickupQrTargetInput.value = normalized;
                        pickupQrTargetInput.dispatchEvent(new Event('input', { bubbles: true }));
                        pickupQrTargetInput.dispatchEvent(new Event('change', { bubbles: true }));
                        await closePickupQrModal();
                    }
                );
                pickupQrScannerRunning = true;
            } catch (error) {
                console.error(error);
                showPickupQrError('Não foi possível acessar a câmera. Permita o acesso e tente novamente.');
                await stopPickupQrScanner();
            }
        };

        document.querySelectorAll('[data-open-qr-scanner="1"]').forEach((button) => {
            button.addEventListener('click', async () => {
                const targetInputId = String(button.getAttribute('data-target-input-id') || '');
                const targetInput = targetInputId ? document.getElementById(targetInputId) : null;
                if (!targetInput) {
                    return;
                }

                pickupQrTargetInput = targetInput;
                pickupQrScannerModal?.classList.remove('hidden');
                pickupQrScannerModal?.classList.add('flex');
                await startPickupQrScanner();
            });
        });

        closePickupQrScannerModal?.addEventListener('click', async () => {
            await closePickupQrModal();
        });
        pickupQrScannerModal?.addEventListener('click', async (event) => {
            if (event.target === pickupQrScannerModal) {
                await closePickupQrModal();
            }
        });
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.pharmacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pharmacy/dashboard.blade.php ENDPATH**/ ?>