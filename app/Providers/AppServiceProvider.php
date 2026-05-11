<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Employee;
use App\Observers\AdminObserver;
use App\Observers\EmployeeObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Automatically seed all document slots whenever a new account is created.
        // Existing slots are never overwritten — only missing ones are inserted.
        Employee::observe(EmployeeObserver::class);
        Admin::observe(AdminObserver::class);
    }
}