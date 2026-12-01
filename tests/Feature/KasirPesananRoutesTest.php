<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class KasirPesananRoutesTest extends TestCase
{
    public function test_guest_is_redirected_to_kasir_login(): void
    {
        $this->get('/Pesanan')
            ->assertRedirect(route('filament.kasir.auth.login'));
    }

    public function test_kasir_cart_page_renders_with_a_valid_store_route(): void
    {
        $this->actingAs(new User())
            ->get('/kasir/keranjang')
            ->assertOk();
    }

    public function test_kasir_can_access_the_kasir_panel_dashboard(): void
    {
        $kasir = new User([
            'name' => 'Kasir',
            'role' => 'kasir',
        ]);

        $this->actingAs($kasir)
            ->get('/kasir')
            ->assertOk();
    }
}
