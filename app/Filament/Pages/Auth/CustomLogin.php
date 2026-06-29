<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class CustomLogin extends BaseLogin
{
    /**
     * Redirect to unified login page instead of showing Filament login.
     */
    public function mount(): void
    {
        // Redirect to the unified login page
        redirect('/login');
    }
}
