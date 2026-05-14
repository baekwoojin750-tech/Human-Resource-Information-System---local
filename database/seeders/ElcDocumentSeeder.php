<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ElcDocumentSeeder extends Seeder
{
    private const SOURCE_DIR = 'seeders/files/ELC';

    public function run(): void
    {
        $sourceDir = database_path(self::SOURCE_DIR);

        if (! is_dir($sourceDir)) {
            $this->command?->warn("ELC source folder not found: {$sourceDir}");
            return;
        }

        $people = $this->people();
        $files = glob($sourceDir . DIRECTORY_SEPARATOR . '*.xlsx') ?: [];

        foreach ($files as $sourcePath) {
            $fileName = basename($sourcePath);
            $match = $this->matchPerson(pathinfo($fileName, PATHINFO_FILENAME), $people);

            if (! $match) {
                $this->command?->warn("Skipped {$fileName}: no matching user found.");
                continue;
            }

            $storedId = $match['type'] === 'admin'
                ? 900000 + $match['model']->id
                : $match['model']->id;

            $storagePath = "files/{$match['type']}/{$match['model']->id}/ELC/{$fileName}";
            $existing = EmployeeDocument::where('employee_id', $storedId)
                ->where('document_type', 'ELC')
                ->first();

            if ($existing && Storage::disk('local')->exists($existing->file_path)) {
                $this->command?->info("Skipped {$fileName}: ELC already exists for {$match['model']->full_name}.");
                continue;
            }

            if ($existing) {
                $storagePath = $existing->file_path;
            }

            Storage::disk('local')->put($storagePath, file_get_contents($sourcePath));

            EmployeeDocument::updateOrCreate(
                [
                    'employee_id' => $storedId,
                    'document_type' => 'ELC',
                ],
                [
                    'file_path' => $storagePath,
                    'original_name' => $fileName,
                    'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'size' => filesize($sourcePath),
                ]
            );

            $this->command?->info("Seeded {$fileName} for {$match['model']->full_name}.");
        }
    }

    private function people(): array
    {
        $admins = Admin::all()->map(fn (Admin $admin) => $this->person($admin, 'admin'));
        $employees = Employee::all()->map(fn (Employee $employee) => $this->person($employee, 'employee'));

        return $admins->merge($employees)->values()->all();
    }

    private function person($model, string $type): array
    {
        $normalizedName = $this->normalize($model->full_name);
        $parts = preg_split('/\s+/', $normalizedName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $surname = end($parts) ?: $normalizedName;

        return [
            'model' => $model,
            'type' => $type,
            'name' => $normalizedName,
            'surname' => $surname,
            'first_initial' => Str::substr($normalizedName, 0, 1),
            'priority' => $this->priority($model, $type),
        ];
    }

    private function matchPerson(string $fileStem, array $people): ?array
    {
        $normalized = $this->normalize($fileStem);
        $parts = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $surname = $parts[0] ?? $normalized;
        $initial = $parts[1] ?? null;

        $matches = array_values(array_filter($people, function (array $person) use ($surname, $initial) {
            if ($person['surname'] !== $surname) {
                return false;
            }

            return ! $initial || $person['first_initial'] === $initial;
        }));

        if (count($matches) === 0) {
            $matches = array_values(array_filter($people, function (array $person) use ($surname, $initial) {
                if (! Str::contains($person['name'], $surname)) {
                    return false;
                }

                return ! $initial || $person['first_initial'] === $initial;
            }));
        }

        if (count($matches) === 0) {
            return null;
        }

        usort($matches, fn (array $a, array $b) => $a['priority'] <=> $b['priority']);

        return $matches[0];
    }

    private function priority($model, string $type): int
    {
        if ($type === 'admin') {
            return 0;
        }

        return match (strtoupper((string) ($model->employment_status ?? ''))) {
            'PERMANENT' => 1,
            'CONTRACTUAL' => 2,
            'COSW' => 3,
            'JO' => 4,
            default => 5,
        };
    }

    private function normalize(string $value): string
    {
        $value = Str::ascii($value);
        $value = strtoupper($value);
        $value = preg_replace('/\b(JR|SR|III|II|IV)\b\.?/', ' ', $value) ?? $value;
        $value = preg_replace('/[^A-Z0-9-]+/', ' ', $value) ?? $value;
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;

        return trim($value);
    }
}
