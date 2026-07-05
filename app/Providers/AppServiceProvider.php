<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Laravel\Pulse\Facades\Pulse;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Gate::define('viewPulse', function (User $user) {
            return $user->isAdmin();
        });
        // Mengunci akses Pulse hanya untuk user dengan email admin dinas
        Pulse::user(fn($user) => [
            'name' => $user->name,
            'extra' => $user->email,
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name),
        ]);

        Gate::define('viewPulse', function (User $user) {
            return $user->email === 'admin@sumbabaratdaya.go.id';
        });
    }
}
