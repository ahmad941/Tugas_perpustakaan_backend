<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class StandardizeCampusEmailsSeeder extends Seeder
{
    private const DOMAIN = 'krw.horizon.ac.id';

    public function run(): void
    {
        DB::transaction(function (): void {
            $accounts = [];

            foreach ([
                'mahasiswa' => ['table' => 'mahasiswa', 'name_column' => 'nama', 'suffix' => '.fict'],
                'dosen' => ['table' => 'dosen', 'name_column' => 'nama', 'suffix' => ''],
            ] as $type => $configuration) {
                $records = DB::table($configuration['table'])
                    ->join('users', 'users.id_user', '=', $configuration['table'].'.id_user')
                    ->orderBy('users.id_user')
                    ->get([
                        'users.id_user',
                        $configuration['table'].'.'.$configuration['name_column'].' as profile_name',
                        'users.nama as user_name',
                    ]);

                foreach ($records as $record) {
                    $userId = (int) $record->id_user;

                    if (isset($accounts[$userId])) {
                        throw new RuntimeException("Pengguna {$userId} terhubung sebagai mahasiswa dan dosen; email tidak diubah.");
                    }

                    $name = trim((string) ($record->profile_name ?: $record->user_name));
                    $localPart = $this->localPart($name).$configuration['suffix'];

                    $accounts[$userId] = [
                        'type' => $type,
                        'local_part' => $localPart,
                    ];
                }
            }

            $userIds = array_keys($accounts);
            $usedEmails = DB::table('users')
                ->whereNotIn('id_user', $userIds)
                ->pluck('email')
                ->map(fn (string $email): string => strtolower($email))
                ->all();
            $usedEmails = array_fill_keys($usedEmails, true);

            foreach ($accounts as $userId => &$account) {
                $base = $account['local_part'];
                $candidate = $base;
                $suffix = 2;

                while (isset($usedEmails[strtolower($candidate.'@'.self::DOMAIN)])) {
                    $candidate = $base.$suffix++;
                }

                $account['email'] = strtolower($candidate.'@'.self::DOMAIN);
                $usedEmails[$account['email']] = true;
            }
            unset($account);

            foreach ($accounts as $userId => $account) {
                $temporaryEmail = "__campus-email-{$userId}@invalid.local";
                $suffix = 2;

                while (DB::table('users')->where('email', $temporaryEmail)->exists()) {
                    $temporaryEmail = "__campus-email-{$userId}-{$suffix}@invalid.local";
                    $suffix++;
                }

                DB::table('users')
                    ->where('id_user', $userId)
                    ->update(['email' => $temporaryEmail, 'updated_at' => now()]);
            }

            foreach ($accounts as $userId => $account) {
                DB::table('users')
                    ->where('id_user', $userId)
                    ->update(['email' => $account['email'], 'updated_at' => now()]);
            }

            $this->command?->info(sprintf(
                'Standardized %d student and %d faculty email addresses.',
                count(array_filter($accounts, fn (array $account): bool => $account['type'] === 'mahasiswa')),
                count(array_filter($accounts, fn (array $account): bool => $account['type'] === 'dosen')),
            ));
        });
    }

    private function localPart(string $name): string
    {
        $name = preg_replace('/,.*$/u', '', $name) ?? $name;
        $name = preg_replace('/^(?:(?:Prof|Dr|Ir|H|Hj)\.?\s+)+/iu', '', $name) ?? $name;
        $localPart = Str::slug(Str::ascii($name), '.');

        return $localPart !== '' ? $localPart : 'pengguna';
    }
}
