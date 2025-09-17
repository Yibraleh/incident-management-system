<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use App\Http\Responses\LoginResponse;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

public function toResponse($request)
{
    $user = $request->user();

    if(in_array($user->role, ['it', 'admin'])) {
        if(!$user->is_approved) {
            return redirect()->route('waiting.page');
        }
    }

    // Normal redirect for approved users
    return redirect()->intended($this->redirectPath());
}


}
