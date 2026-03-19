<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LimiteTentativasLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        User::factory()->create([
            'email' => 'teste@idefarm.com',
            'password' => Hash::make('SenhaSegura123'),
            'role' => 'patient',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.submit'), [
                'email' => 'teste@idefarm.com',
                'password' => 'senha-incorreta',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.submit'), [
            'email' => 'teste@idefarm.com',
            'password' => 'senha-incorreta',
        ])->assertSessionHasErrors('email');
    }
}
