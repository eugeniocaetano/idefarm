<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'index'])->name('home');
Route::get('/inicial', [PublicPageController::class, 'index'])->name('index');
Route::get('/buscar-medicamentos', [PublicPageController::class, 'searchMedicines'])->name('public.search');
Route::get('/buscar-medicamentos/sugestoes', [PublicPageController::class, 'searchSuggestions'])->name('public.search.suggestions');
Route::get('/mozambique/localidades', [PublicPageController::class, 'mozambiqueLocations'])->name('public.mozambique.locations');
Route::get('/sobre', [PublicPageController::class, 'about'])->name('about');
Route::get('/privacidade', [PublicPageController::class, 'privacy'])->name('privacy');
Route::get('/termos', [PublicPageController::class, 'terms'])->name('terms');
Route::get('/regras-vendedor', [PublicPageController::class, 'sellerRules'])->name('seller.rules');
Route::get('/politica-envios-devolucoes', [PublicPageController::class, 'sellerShipping'])->name('seller.shipping');
Route::get('/ajuda-lojistas', [PublicPageController::class, 'sellerHelp'])->name('seller.help');
Route::get('/faq', [PublicPageController::class, 'helpFaq'])->name('help.faq');
Route::get('/rastreamento-reserva', [PublicPageController::class, 'helpTracking'])->name('help.tracking');
Route::get('/cancelamentos-trocas', [PublicPageController::class, 'helpCancellations'])->name('help.cancellations');
Route::get('/seguranca-privacidade', [PublicPageController::class, 'helpSecurity'])->name('help.security');
Route::get('/resolucao-conflitos', [PublicPageController::class, 'helpDisputes'])->name('help.disputes');
Route::get('/contactos', [PublicPageController::class, 'contact'])->name('contact');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');

    Route::get('/cadastro/paciente', [AuthController::class, 'showPatientRegister'])->name('register.patient');
    Route::post('/cadastro/paciente', [AuthController::class, 'registerPatient'])->name('register.patient.submit');

    Route::get('/cadastro/farmacia', [AuthController::class, 'showPharmacyRegister'])->name('register.pharmacy');
    Route::post('/cadastro/farmacia', [AuthController::class, 'registerPharmacy'])->name('register.pharmacy.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::post('/tema/alternar', [AuthController::class, 'toggleDarkMode'])
    ->middleware('auth')
    ->name('theme.toggle');

Route::middleware('auth')->group(function () {
    Route::get('/senha-inicial', [AuthController::class, 'showForcePasswordChange'])->name('password.force');
    Route::post('/senha-inicial', [AuthController::class, 'updateForcedPassword'])->name('password.force.update');
});

Route::middleware(['auth', 'force_password_change', 'role:patient'])->prefix('paciente')->name('patient.')->group(function () {
    Route::get('/painel', [PatientController::class, 'dashboard'])->name('dashboard')->middleware('permission:patient_access_dashboard');
    Route::get('/perfil', [PatientController::class, 'profile'])->name('profile')->middleware('permission:patient_manage_profile');
    Route::get('/configuracoes', [PatientController::class, 'settings'])->name('settings')->middleware('permission:patient_manage_settings');
    Route::get('/buscar', [PatientController::class, 'search'])->name('search')->middleware('permission:patient_search_medicines');
    Route::get('/buscar/sugestoes', [PatientController::class, 'searchSuggestions'])->name('search.suggestions')->middleware('permission:patient_search_medicines');
    Route::post('/perfil', [PatientController::class, 'updateProfile'])->name('profile.update')->middleware('permission:patient_manage_profile');
    Route::post('/configuracoes', [PatientController::class, 'updateSettings'])->name('settings.update')->middleware('permission:patient_manage_settings');
    Route::get('/carrinho', [ReservationController::class, 'cart'])->name('cart.show')->middleware('permission:patient_reserve_medicines');
    Route::post('/carrinho', [ReservationController::class, 'addToCart'])->name('cart.add')->middleware('permission:patient_reserve_medicines');
    Route::patch('/carrinho/{cartItem}', [ReservationController::class, 'updateCartItem'])->name('cart.update')->middleware('permission:patient_reserve_medicines');
    Route::delete('/carrinho/{cartItem}', [ReservationController::class, 'removeCartItem'])->name('cart.remove')->middleware('permission:patient_reserve_medicines');
    Route::post('/carrinho/preparar-checkout', [ReservationController::class, 'prepareCheckout'])->name('cart.prepare_checkout')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas/{reserva}/recomprar', [ReservationController::class, 'reorder'])->name('reservations.reorder')->middleware('permission:patient_reserve_medicines');
    Route::patch('/reservas/{reserva}/cancelar', [PatientController::class, 'cancelReservation'])->name('reservations.cancel')->middleware('permission:patient_cancel_reservations');
    Route::get('/reservas/pagamento/mpesa', [ReservationController::class, 'mpesaPaymentPage'])->name('reservations.mpesa.page')->middleware('permission:patient_reserve_medicines');
    Route::get('/reservas/pagamento', [ReservationController::class, 'checkout'])->name('reservations.checkout')->middleware('permission:patient_reserve_medicines');
    Route::get('/reservas/{reserva}/sucesso', [ReservationController::class, 'success'])->name('reservations.success')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas/paypal/iniciar', [ReservationController::class, 'startPayPalCheckout'])->name('reservations.paypal.start')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas/paypal/criar-ordem', [ReservationController::class, 'createPayPalOrder'])->name('reservations.paypal.create_order')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas/paypal/capturar-ordem', [ReservationController::class, 'capturePayPalOrder'])->name('reservations.paypal.capture_order')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas/mpesa/pagar', [ReservationController::class, 'pagarMpesa'])->name('reservations.mpesa.pay')->middleware('permission:patient_reserve_medicines');
    Route::post('/reservas', [ReservationController::class, 'store'])->name('reservations.store')->middleware('permission:patient_reserve_medicines');
});

Route::middleware(['auth', 'force_password_change', 'role:pharmacy'])->prefix('farmacia')->name('pharmacy.')->group(function () {
    Route::get('/painel', [PharmacyController::class, 'dashboard'])->name('dashboard')->middleware('permission:pharmacy_access_dashboard');
    Route::get('/pesquisa', [PharmacyController::class, 'globalSearch'])->name('search')->middleware('permission:pharmacy_access_dashboard');
    Route::get('/catalogo', [PharmacyController::class, 'catalog'])->name('catalog')->middleware('permission:pharmacy_manage_catalog');
    Route::get('/reservas', [PharmacyController::class, 'reservations'])->name('reservations')->middleware('permission:pharmacy_manage_reservations');
    Route::get('/notificacoes', [PharmacyController::class, 'notifications'])->name('notifications')->middleware('permission:pharmacy_manage_notifications');
    Route::get('/perfil', [PharmacyController::class, 'profile'])->name('profile')->middleware('permission:pharmacy_manage_profile');
    Route::get('/configuracoes', [PharmacyController::class, 'settings'])->name('settings')->middleware('permission:pharmacy_manage_settings');
    Route::patch('/reservas/{reserva}/estado', [PharmacyController::class, 'updateReservationStatus'])->name('reservations.status')->middleware('permission:pharmacy_manage_reservations');
    Route::post('/notificacoes/{notification}/lida', [PharmacyController::class, 'markNotificationRead'])->name('notifications.read')->middleware('permission:pharmacy_manage_notifications');
    Route::post('/notificacoes/marcar-todas-lidas', [PharmacyController::class, 'markAllNotificationsRead'])->name('notifications.read_all')->middleware('permission:pharmacy_manage_notifications');
    Route::post('/perfil', [PharmacyController::class, 'updateProfile'])->name('profile.update')->middleware('permission:pharmacy_manage_profile');
    Route::post('/configuracoes', [PharmacyController::class, 'updateSettings'])->name('settings.update')->middleware('permission:pharmacy_manage_settings');
    Route::get('/farmacos/novo', [PharmacyController::class, 'createMedicine'])->name('medicines.create')->middleware('permission:pharmacy_manage_catalog');
    Route::post('/farmacos', [PharmacyController::class, 'storeMedicine'])->name('medicines.store')->middleware('permission:pharmacy_manage_catalog');
    Route::get('/farmacos/{medicine}/editar', [PharmacyController::class, 'editMedicine'])->name('medicines.edit')->middleware('permission:pharmacy_manage_catalog');
    Route::put('/farmacos/{medicine}', [PharmacyController::class, 'updateMedicine'])->name('medicines.update')->middleware('permission:pharmacy_manage_catalog');
    Route::patch('/farmacos/{medicine}/visibilidade', [PharmacyController::class, 'updateVisibility'])->name('medicines.visibility')->middleware('permission:pharmacy_manage_catalog');
    Route::delete('/farmacos/{medicine}', [PharmacyController::class, 'destroyMedicine'])->name('medicines.destroy')->middleware('permission:pharmacy_manage_catalog');
});

Route::middleware(['auth', 'force_password_change', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/painel', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/painel/series-temporais', [AdminController::class, 'dashboardTimelineSeries'])->name('dashboard.timeline_series');
    Route::get('/pesquisa', [AdminController::class, 'globalSearch'])->name('search');
    Route::get('/pesquisa/sugestoes', [AdminController::class, 'searchSuggestions'])->name('search.suggestions');
    Route::get('/farmacias', [AdminController::class, 'farmacias'])->name('farmacias');
    Route::get('/perfil', [AdminController::class, 'perfil'])->name('profile');
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::get('/vendas', [AdminController::class, 'vendas'])->name('vendas');
    Route::get('/auditoria', [AdminController::class, 'auditoria'])->name('auditoria');
    Route::get('/notificacoes', [AdminController::class, 'notificacoes'])->name('notificacoes');
    Route::get('/configuracoes', [AdminController::class, 'configuracoes'])->name('settings');
    Route::get('/controle-acesso', [AdminController::class, 'controleAcesso'])->name('access_control')->middleware('permission:manage_access_control');
    Route::get('/financeiro/split', [AdminController::class, 'splitPagamentos'])->name('split');
    Route::get('/financeiro/repasses', [AdminController::class, 'repasses'])->name('repasses');
    Route::post('/financeiro/repasses/autorizar', [AdminController::class, 'autorizarRepasse'])->name('repasses.autorizar');
    Route::post('/financeiro/repasses/{payout}/pago', [AdminController::class, 'marcarRepassePago'])->name('repasses.pago');
    Route::post('/financeiro/repasses/{payout}/consultar', [AdminController::class, 'consultarRepasseMpesa'])->name('repasses.consultar');
    Route::get('/geofencing', [AdminController::class, 'geofencing'])->name('geofencing');
    Route::post('/geofencing/{pharmacy}', [AdminController::class, 'validarGeofencing'])->name('geofencing.validar');
    Route::get('/heatmap', [AdminController::class, 'heatmap'])->name('heatmap');
    Route::get('/performance', [AdminController::class, 'performance'])->name('performance');
    Route::get('/logs', [AdminController::class, 'systemLogs'])->name('logs');
    Route::get('/usuarios/{user}', [AdminController::class, 'exibirUsuario'])->name('users.show');
    Route::post('/controle-acesso/usuarios/{user}', [AdminController::class, 'updateUserAccess'])->name('access_control.update_user')->middleware('permission:manage_access_control');
    Route::get('/saude-sistema', [AdminController::class, 'saudeSistema'])->name('saude')->middleware('permission:view_system_health');
    Route::get('/saude-sistema/exportar-csv', [AdminController::class, 'exportarSaudeSistemaCsv'])->name('saude.exportar_csv')->middleware('permission:view_system_health');
    Route::get('/comunicados', [AdminController::class, 'comunicados'])->name('comunicados')->middleware('permission:manage_announcements');
    Route::post('/comunicados', [AdminController::class, 'storeComunicado'])->name('comunicados.store')->middleware('permission:manage_announcements');
    Route::patch('/comunicados/{comunicado}/alternar', [AdminController::class, 'alternarComunicado'])->name('comunicados.alternar')->middleware('permission:manage_announcements');
    Route::delete('/comunicados/{comunicado}', [AdminController::class, 'removerComunicado'])->name('comunicados.remover')->middleware('permission:manage_announcements');
    Route::post('/farmacias/{pharmacy}/aprovar', [AdminController::class, 'approvePharmacy'])->name('pharmacies.approve')->middleware('permission:manage_pharmacies');
    Route::post('/farmacias/{pharmacy}/bloquear', [AdminController::class, 'blockPharmacy'])->name('pharmacies.block')->middleware('permission:manage_pharmacies');
    Route::post('/farmacias/{pharmacy}/desbloquear', [AdminController::class, 'unblockPharmacy'])->name('pharmacies.unblock')->middleware('permission:manage_pharmacies');
    Route::post('/farmacias/{pharmacy}/rejeitar', [AdminController::class, 'rejectPharmacy'])->name('pharmacies.reject')->middleware('permission:manage_pharmacies');
    Route::put('/farmacias/{pharmacy}/comissao', [AdminController::class, 'updatePharmacyCommission'])->name('pharmacies.commission.update')->middleware('permission:manage_pharmacies');
    Route::get('/farmacias/{pharmacy}', [AdminController::class, 'showPharmacy'])->name('pharmacies.show')->middleware('permission:manage_pharmacies');
    Route::get('/farmacias/{pharmacy}/documentos/{document}', [AdminController::class, 'viewPharmacyDocument'])->name('pharmacies.documents.view')->middleware('permission:manage_pharmacies');
    Route::get('/dashboard/exportar-reservas', [AdminController::class, 'exportDashboardReservations'])->name('dashboard.export_reservations');
    Route::get('/dashboard/exportar-vendas', [AdminController::class, 'exportDashboardSales'])->name('dashboard.export_sales');
    Route::post('/notificacoes/{notification}/lida', [AdminController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notificacoes/marcar-todas-lidas', [AdminController::class, 'markAllNotificationsRead'])->name('notifications.read_all');
    Route::post('/perfil', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/configuracoes', [AdminController::class, 'updateSettings'])->name('settings.update');
});
