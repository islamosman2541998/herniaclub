<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Imports the accounts of the old WordPress site from an SQL export of its users table.
 * Passwords are copied as they are (WordPress hashes): each user signs in with the same password,
 * and the hash is upgraded to Laravel's at that first sign-in. The SQL file is read only, never copied.
 */
class ImportWordPressUsers extends Command
{
    protected $signature = 'wp:import-users {file : Path to the SQL export of the WordPress users table}
                            {--admin=1 : WordPress user IDs that become dashboard admins (comma separated)}';

    protected $description = 'Import the WordPress users (with their existing passwords) into the dashboard';

    public function handle(): int
    {
        $file = $this->argument('file');
        if (! is_file($file)) {
            $this->error("File not found: $file");

            return self::FAILURE;
        }

        $rows = $this->parse(file_get_contents($file));
        if (! $rows) {
            $this->error('No WordPress users found in the file.');

            return self::FAILURE;
        }

        $admins = array_map('intval', explode(',', (string) $this->option('admin')));
        $done = 0;
        foreach ($rows as $row) {
            $email = strtolower(trim($row['user_email']));
            $existing = DB::table('users')->where('wp_id', $row['ID'])->orWhere('email', $email)->first();
            $values = [
                'wp_id' => (int) $row['ID'],
                'name' => trim($row['display_name']) ?: $row['user_login'],
                'username' => $row['user_login'],
                'email' => $email,
                'role' => in_array((int) $row['ID'], $admins, true) ? 'admin' : 'editor',
                'updated_at' => now(),
            ];
            // Written with the query builder so the WordPress hash is stored as is (the model would hash it again).
            if ($existing) {
                // Keep a password that was already upgraded to Laravel's format.
                if (str_starts_with((string) $existing->password, '$P$') || str_starts_with((string) $existing->password, '$wp$')) {
                    $values['password'] = $row['user_pass'];
                }
                DB::table('users')->where('id', $existing->id)->update($values);
            } else {
                DB::table('users')->insert($values + [
                    'password' => $row['user_pass'],
                    'is_active' => true,
                    'created_at' => Carbon::parse($row['user_registered'] ?: now()),
                ]);
            }
            $done++;
        }

        $this->info("Imported $done WordPress users.");
        $this->table(['WP ID', 'Username', 'Name', 'Role'], DB::table('users')->whereNotNull('wp_id')->orderBy('wp_id')
            ->get(['wp_id', 'username', 'name', 'role'])->map(fn ($u) => (array) $u)->all());

        return self::SUCCESS;
    }

    /** Rows of "INSERT INTO `<prefix>users` (...) VALUES (...)" statements. */
    protected function parse(string $sql): array
    {
        $rows = [];
        preg_match_all('/INSERT INTO `(\w*users)`\s*(?:\(([^)]*)\))?\s*VALUES\s*(.+?);\s*$/ims', $sql, $statements, PREG_SET_ORDER);
        foreach ($statements as $statement) {
            $columns = $statement[2] !== ''
                ? array_map(fn ($c) => trim($c, " `\n\r\t"), explode(',', $statement[2]))
                : ['ID', 'user_login', 'user_pass', 'user_nicename', 'user_email', 'user_url', 'user_registered', 'user_activation_key', 'user_status', 'display_name'];
            preg_match_all("/\\(((?:'(?:[^'\\\\]|\\\\.|'')*'|[^)'])*)\\)/s", $statement[3], $tuples);
            foreach ($tuples[1] as $tuple) {
                preg_match_all("/'((?:[^'\\\\]|\\\\.|'')*)'|(-?\\d+(?:\\.\\d+)?|NULL)/s", $tuple, $values, PREG_SET_ORDER);
                $values = array_map(fn ($v) => isset($v[2]) && $v[2] !== '' ? ($v[2] === 'NULL' ? null : $v[2]) : stripcslashes(str_replace("''", "'", $v[1])), $values);
                if (count($values) === count($columns)) {
                    $rows[] = array_combine($columns, $values);
                }
            }
        }

        return array_values(array_filter($rows, fn ($r) => ! empty($r['user_login']) && ! empty($r['user_email'])));
    }
}
