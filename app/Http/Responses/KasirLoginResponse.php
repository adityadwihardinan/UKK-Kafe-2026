<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Illuminate\Http\RedirectResponse;

class KasirLoginResponse implements LoginResponse
{
    public function toResponse($request): RedirectResponse
    {
        return new RedirectResponse(route('pesanan.index'));
    }
}
