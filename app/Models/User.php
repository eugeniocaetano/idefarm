<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'must_change_password',
        'role',
        'phone',
        'address',
        'avatar_path',
        'latitude',
        'longitude',
        'notificar_estoque_baixo',
        'painel_compacto',
        'dark_mode',
        'is_active',
        'permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'notificar_estoque_baixo' => 'boolean',
            'painel_compacto' => 'boolean',
            'dark_mode' => 'boolean',
            'is_active' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function hasPermission(string $permission): bool
    {
        $role = strtolower((string) $this->role);
        $normalizedRole = match ($role) {
            'administrador' => 'admin',
            'farmacia' => 'pharmacy',
            'paciente' => 'patient',
            default => $role,
        };

        if ($normalizedRole === 'admin') {
            return true;
        }

        $permissions = $this->permissions;
        if (! is_array($permissions) || $permissions === []) {
            $permissions = $this->defaultPermissionsByRole($normalizedRole);
        }

        return in_array($permission, $permissions, true);
    }

    private function defaultPermissionsByRole(string $role): array
    {
        return match ($role) {
            'pharmacy' => [
                'pharmacy_access_dashboard',
                'pharmacy_manage_profile',
                'pharmacy_manage_settings',
                'pharmacy_manage_reservations',
                'pharmacy_manage_notifications',
                'pharmacy_manage_catalog',
            ],
            'patient' => [
                'patient_access_dashboard',
                'patient_manage_profile',
                'patient_manage_settings',
                'patient_search_medicines',
                'patient_reserve_medicines',
                'patient_cancel_reservations',
            ],
            default => [],
        };
    }

    public function pharmacy(): HasOne
    {
        return $this->hasOne(Pharmacy::class);
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'paciente_id');
    }

    public function carrinhoReserva(): HasOne
    {
        return $this->hasOne(CarrinhoReserva::class, 'paciente_id');
    }

    public function gestorFarmacias(): HasMany
    {
        return $this->hasMany(GestorFarmacia::class, 'usuario_id');
    }
}
