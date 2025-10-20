<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Eloquent\EloquentPaymentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra serviços e bindings no container.
     */
    public function register(): void
    {
        $this->app->bind(PaymentRepositoryInterface::class, EloquentPaymentRepository::class);
    }

    /**
     * Executa ações após o registro de serviços.
     */
    public function boot(): void
    {
        //
    }
}
