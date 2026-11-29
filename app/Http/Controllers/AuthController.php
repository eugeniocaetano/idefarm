<?php

namespace App\Http\Controllers;

use App\Models\GestorFarmacia;
use App\Models\AdminNotification;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        if ($request->filled('redirect')) {
            $request->session()->put('url.intended', $request->string('redirect')->toString());
        }

        $intendedUrl = (string) $request->session()->get('url.intended', '');
        $registerAsPatient = str_contains($intendedUrl, '/paciente/');

        return view('auth.login', [
            'registerAsPatient' => $registerAsPatient,
            'intendedUrl' => $intendedUrl,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->throttleKey((string) $validated['email'], (string) $request->ip());
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Muitas tentativas de login. Tente novamente em {$seconds} segundos.",
            ]);
        }

        $credentials = [
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withInput()->withErrors([
                'email' => 'Credenciais invalidas.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $user = Auth::user();
        $normalizedRole = $this->normalizeRole($user->role);

        if ($normalizedRole === 'pharmacy') {
            $pharmacy = $user->pharmacy;
            $state = strtolower((string) ($pharmacy?->estado ?? 'pendente'));

            if ($state !== 'aprovada') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = $state === 'bloqueada'
                    ? $this->blockedMessage($pharmacy?->motivo_estado)
                    : 'Cadastro de farmácia pendente de aprovação do administrador.';

                return back()->withInput()->withErrors([
                    'email' => $message,
                ]);
            }
        }

        $request->session()->regenerate();

        if ((bool) ($user?->must_change_password ?? false)) {
            return redirect()->route('password.force');
        }

        return redirect()
            ->intended($this->routeByRole($user->role))
            ->with('status', 'Login efetuado com sucesso.');
    }

    public function showPatientRegister(Request $request): View
    {
        if ($request->filled('redirect')) {
            $request->session()->put('url.intended', $request->string('redirect')->toString());
        }

        return view('auth.register-patient');
    }

    public function registerPatient(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'],
            'password' => $data['password'],
            'role' => 'patient',
        ]);

        Auth::login($user);

        return redirect()
            ->intended(route('patient.dashboard'))
            ->with('status', 'Conta criada com sucesso. Bem-vindo!');
    }

    public function showPharmacyRegister(): View
    {
        return view('auth.register-pharmacy');
    }

    public function registerPharmacy(Request $request): View
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'nome' => ['required', 'string', 'max:255'],
            'numero_licenca' => ['required', 'string', 'max:150', Rule::unique('pharmacies', 'numero_licenca')],
            'nuit' => ['nullable', 'string', 'max:30', Rule::unique('pharmacies', 'nuit')],
            'telefone' => ['nullable', 'string', 'max:50'],
            'endereco' => ['required', 'string', 'max:255'],
            'cidade' => ['required', 'string', 'max:150'],
            'provincia' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'horario_funcionamento' => ['required', 'string', 'max:255'],
            'atendimento_24h' => ['nullable', 'boolean'],
            'documento_nuit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'documento_alvara_licenca' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'documento_bi_responsavel' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'documento_comprovativo_endereco' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $documentoNuit = $this->storePharmacyDocument($request->file('documento_nuit'), 'nuit');
        $documentoAlvaraLicenca = $this->storePharmacyDocument($request->file('documento_alvara_licenca'), 'alvara-licenca');
        $documentoBiResponsavel = $this->storePharmacyDocument($request->file('documento_bi_responsavel'), 'bi-responsavel');
        $documentoComprovativoEndereco = $this->storePharmacyDocument($request->file('documento_comprovativo_endereco'), 'comprovativo-endereco');

        $is24h = $request->boolean('atendimento_24h')
            || strtolower(trim((string) $data['horario_funcionamento'])) === '24h';

        $scheduleLabel = $is24h ? '24h' : (string) $data['horario_funcionamento'];
        [$openingTime, $closingTime] = $this->extractSchedule($scheduleLabel);
        $temporaryPassword = Str::upper(Str::random(10));

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $temporaryPassword,
            'must_change_password' => true,
            'role' => 'pharmacy',
            'phone' => $data['telefone'] ?? null,
            'address' => $data['endereco'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ]);

        $pharmacy = Pharmacy::create([
            'user_id' => $user->id,
            'nome' => $data['nome'],
            'numero_licenca' => $data['numero_licenca'],
            'nuit' => $data['nuit'] ?? null,
            'trade_name' => $data['nome'],
            'cnpj' => $data['numero_licenca'],
            'phone' => $data['telefone'] ?? null,
            'email' => $data['email'],
            'endereco' => $data['endereco'],
            'address' => $data['endereco'],
            'cidade' => $data['cidade'],
            'provincia' => $data['provincia'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'opening_time' => $openingTime,
            'closing_time' => $closingTime,
            'horario_funcionamento' => $scheduleLabel,
            'mostrar_estoque_busca' => true,
            'documento_nuit_path' => $documentoNuit['path'],
            'documento_nuit_nome' => $documentoNuit['name'],
            'documento_nuit_mime' => $documentoNuit['mime'],
            'documento_alvara_licenca_path' => $documentoAlvaraLicenca['path'],
            'documento_alvara_licenca_nome' => $documentoAlvaraLicenca['name'],
            'documento_alvara_licenca_mime' => $documentoAlvaraLicenca['mime'],
            'documento_bi_responsavel_path' => $documentoBiResponsavel['path'],
            'documento_bi_responsavel_nome' => $documentoBiResponsavel['name'],
            'documento_bi_responsavel_mime' => $documentoBiResponsavel['mime'],
            'documento_comprovativo_endereco_path' => $documentoComprovativoEndereco['path'],
            'documento_comprovativo_endereco_nome' => $documentoComprovativoEndereco['name'],
            'documento_comprovativo_endereco_mime' => $documentoComprovativoEndereco['mime'],
            'estado' => 'pendente',
            'criado_em' => now(),
            'atualizado_em' => now(),
        ]);

        GestorFarmacia::updateOrCreate(
            [
                'usuario_id' => $user->id,
                'farmacia_id' => $pharmacy->id,
            ],
            [
                'cargo' => null,
            ]
        );

        AdminNotification::create([
            'type' => 'pharmacy_registration',
            'title' => 'Nova farmácia cadastrada',
            'message' => "A farmácia {$pharmacy->nome} foi cadastrada e aguarda aprovação.",
            'data' => [
                'farmacia_id' => $pharmacy->id,
                'nome_farmacia' => $pharmacy->nome,
                'licenca' => $pharmacy->numero_licenca,
                'cidade' => $pharmacy->cidade,
                'provincia' => $pharmacy->provincia,
                'nuit' => $pharmacy->nuit,
            ],
        ]);

        return view('auth.register-pharmacy-success', [
            'pharmacy' => $pharmacy,
            'temporaryPassword' => $temporaryPassword,
            'loginEmail' => (string) $user->email,
        ]);
    }

    public function showForcePasswordChange(Request $request): View
    {
        return view('auth.force-password-change', [
            'user' => $request->user(),
        ]);
    }

    public function updateForcedPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update([
            'password' => $data['password'],
            'must_change_password' => false,
        ]);

        return redirect()->to($this->routeByRole((string) $request->user()->role))
            ->with('status', 'Senha atualizada com sucesso.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Sessao terminada com sucesso.');
    }

    public function toggleDarkMode(Request $request): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $newDarkMode = ! (bool) ($user?->dark_mode ?? false);

        $user?->update([
            'dark_mode' => $newDarkMode,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'dark_mode' => $newDarkMode,
                'message' => $newDarkMode ? 'Modo escuro ativado.' : 'Modo escuro desativado.',
            ]);
        }

        return back()->with('status', $newDarkMode ? 'Modo escuro ativado.' : 'Modo escuro desativado.');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        return redirect()->to($this->routeByRole($role));
    }

    private function normalizeRole(string $role): string
    {
        return match (strtolower(trim($role))) {
            'paciente' => 'patient',
            'farmacia' => 'pharmacy',
            'administrador' => 'admin',
            default => strtolower(trim($role)),
        };
    }

    private function routeByRole(string $role): string
    {
        $normalizedRole = $this->normalizeRole($role);

        return match ($normalizedRole) {
            'admin' => route('admin.dashboard'),
            'pharmacy' => route('pharmacy.dashboard'),
            default => route('patient.dashboard'),
        };
    }

    private function extractSchedule(string $raw): array
    {
        $normalized = strtolower(trim($raw));
        if (in_array($normalized, ['24h', '24 horas', '24horas'], true)) {
            return ['00:00:00', '23:59:59'];
        }

        if (preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/i', $raw, $matches) === 1) {
            return [
                sprintf('%s:00', $matches[1]),
                sprintf('%s:00', $matches[2]),
            ];
        }

        return ['08:00:00', '20:00:00'];
    }

    private function storePharmacyDocument($file, string $slug): array
    {
        if (! $file) {
            return [
                'path' => null,
                'name' => null,
                'mime' => null,
            ];
        }

        $folder = 'pharmacy-documents/'.now()->format('Y/m');
        $filename = Str::uuid()->toString().'-'.$slug.'.'.$file->getClientOriginalExtension();
        $path = Storage::disk('local')->putFileAs($folder, $file, $filename);

        return [
            'path' => $path,
            'name' => (string) $file->getClientOriginalName(),
            'mime' => (string) ($file->getMimeType() ?: $file->getClientMimeType()),
        ];
    }

    private function throttleKey(string $email, string $ip): string
    {
        return strtolower(trim($email)).'|'.$ip;
    }

    private function blockedMessage(?string $motivo): string
    {
        $motivo = trim((string) $motivo);

        if ($motivo === '') {
            return 'Sua farmácia está bloqueada. Contacte o administrador.';
        }

        return 'Sua farmácia está bloqueada: '.$motivo;
    }

}
