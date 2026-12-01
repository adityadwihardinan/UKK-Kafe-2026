<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class KasirLoginResponseTest extends TestCase
{
    public function test_kasir_login_redirects_to_the_order_page(): void
    {
        $this->assertContains('panel:kasir', Livewire::getPersistentMiddleware());

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        User::create([
            'name' => 'Kasir',
            'role' => 'kasir',
            'email' => 'kasir@example.test',
            'password' => Hash::make('password'),
        ]);

        $panel = Filament::getPanel('kasir');
        Filament::setCurrentPanel($panel);
        Filament::bootCurrentPanel();

        Livewire::test(Login::class)
            ->set('data.email', 'kasir@example.test')
            ->set('data.password', 'password')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect(route('pesanan.index'));
    }
}
