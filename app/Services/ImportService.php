<?php

namespace App\Services;

use App\Models\Member;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportService
{
    public function importMembers(string $path, bool $dryRun = false): array
    {
        $churchId = app(TenantContext::class)->trustedId();
        abort_unless($churchId, 403);

        $handle = fopen($path, 'r');
        if (! $handle) {
            return ['imported' => 0, 'errors' => ['Unable to open file.']];
        }

        $headers = fgetcsv($handle);
        if (! $headers) {
            fclose($handle);

            return ['imported' => 0, 'errors' => ['CSV header row is required.']];
        }

        $headers = array_map(fn ($value) => Str::snake(trim((string) $value)), $headers);
        $imported = 0;
        $errors = [];
        $line = 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                $line++;
                $values = [];
                foreach ($headers as $index => $header) {
                    $values[$header] = $row[$index] ?? null;
                }

                if (empty($values['first_name']) || empty($values['last_name'])) {
                    $errors[] = "Line {$line}: first_name and last_name are required.";
                    continue;
                }

                if ($dryRun) {
                    $imported++;
                    continue;
                }

                $email = trim((string) ($values['email'] ?? ''));
                $user = $email !== ''
                    ? User::where('email', $email)->where('church_id', $churchId)->first()
                    : null;

                if (! $user) {
                    if ($email === '' || User::withTrashed()->where('email', $email)->exists()) {
                        do {
                            $email = 'member-'.Str::lower(Str::random(12)).'@church.local';
                        } while (User::withTrashed()->where('email', $email)->exists());
                    }

                    $user = User::create([
                        'church_id' => $churchId,
                        'name' => trim($values['first_name'].' '.$values['last_name']),
                        'email' => $email,
                        'phone' => $values['phone'] ?? null,
                        'password' => Str::password(24),
                        'status' => 'active',
                    ]);
                }

                Member::create([
                    'church_id' => $churchId,
                    'user_id' => $user->id,
                    'member_no' => $values['member_no'] ?? null,
                    'first_name' => $values['first_name'],
                    'last_name' => $values['last_name'],
                    'gender' => $values['gender'] ?? null,
                    'date_of_birth' => $values['date_of_birth'] ?? null,
                    'phone' => $values['phone'] ?? null,
                    'email' => $user->email,
                    'address' => $values['address'] ?? null,
                    'city' => $values['city'] ?? null,
                    'occupation' => $values['occupation'] ?? null,
                    'employer' => $values['employer'] ?? null,
                    'membership_status' => $values['membership_status'] ?? 'active',
                    'joined_at' => $values['joined_at'] ?? now()->toDateString(),
                    'is_minor' => filter_var($values['is_minor'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'consent_profile' => filter_var($values['consent_profile'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ]);

                $imported++;
            }
        } catch (\Throwable $exception) {
            DB::rollBack();
            fclose($handle);
            throw $exception;
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        if ($dryRun) {
            DB::rollBack();
        } else {
            DB::commit();
        }

        return ['imported' => $imported, 'errors' => $errors];
    }
}
