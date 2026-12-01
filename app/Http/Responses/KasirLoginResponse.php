<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Livewire\Features\SupportRedirects\Redirector;

class KasirLoginResponse implements LoginResponse
{
    public function toResponse($request): Redirector
    {
        return redirect()->route('pesanan.index');
    }
}
