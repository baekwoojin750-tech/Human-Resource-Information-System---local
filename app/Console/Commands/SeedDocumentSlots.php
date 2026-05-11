<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Employee;
use App\Observers\AdminObserver;
use App\Observers\EmployeeObserver;
use Illuminate\Console\Command;

class SeedDocumentSlots extends Command
{
    protected $signature   = 'documents:seed-slots
                                {--force : Skip confirmation prompt}';

    protected $description = 'Seed missing document slots for all existing employees and admins.
                               Existing uploaded files are never touched.';

    public function handle(): int
    {
        // ── Employees ─────────────────────────────────────────────────────────
        $employees = Employee::all();

        if ($employees->isEmpty()) {
            $this->line('  No employees found.');
        } else {
            $this->info("Seeding document slots for {$employees->count()} employee(s)...");
            $bar = $this->output->createProgressBar($employees->count());
            $bar->start();

            foreach ($employees as $employee) {
                EmployeeObserver::seedSlots($employee->id);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info('✓ Employee slots done.');
        }

        // ── Admins ────────────────────────────────────────────────────────────
        $admins = Admin::all();

        if ($admins->isEmpty()) {
            $this->line('  No admins found.');
        } else {
            $this->info("Seeding document slots for {$admins->count()} admin(s)...");
            $bar = $this->output->createProgressBar($admins->count());
            $bar->start();

            foreach ($admins as $admin) {
                AdminObserver::seedSlots($admin->id);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info('✓ Admin slots done.');
        }

        $this->newLine();
        $this->info('All document slots are up to date.');

        return self::SUCCESS;
    }
}