<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Gets an account back in when email cannot.
 *
 * Almost every page is behind the `verified` middleware, and the only way
 * past it is a link sent by email. An account that signed up before there
 * was any mail service has no way of receiving that link, so it is held at
 * the verification notice however often it signs in — and asking for a
 * password reset only moves the wait to a second mail that cannot arrive
 * either. This settles both from the machine the database is on.
 */
class RestoreAccountAccess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:restore-access
        {email : The account to let back in}
        {--password= : Set this password too, for when the old one is lost}
        {--ask-password : Ask for the new password instead, so it stays out of the shell history}
        {--keep-sessions : Leave the account signed in where it already is}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark an account verified, drop any password reset it is waiting on, and optionally set its password';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->components->error('No account with that email address.');

            return self::FAILURE;
        }

        $password = $this->newPassword();

        if ($password === false) {
            return self::FAILURE;
        }

        $done = [];

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();

            $done[] = 'marked the address verified';
        }

        $pendingResets = DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        if ($pendingResets > 0) {
            $done[] = 'dropped the password reset it was waiting on';
        }

        if ($password !== null) {
            $user->forceFill(['password' => Hash::make($password)])->save();

            $done[] = 'set the password';
        }

        if (! $this->option('keep-sessions')) {
            $signedOut = DB::table('sessions')->where('user_id', $user->id)->delete();

            if ($signedOut > 0) {
                $done[] = 'signed it out everywhere, so nothing stale is left half way through a check';
            }
        }

        if ($done === []) {
            $this->components->info("{$user->email} was not held up by any of this. Nothing changed.");

            return self::SUCCESS;
        }

        $this->components->info("{$user->email}: ".implode(', ', $done).'.');
        $this->components->warn('Sign in again from a fresh browser session.');

        return self::SUCCESS;
    }

    /**
     * The password to set, null to leave it alone, or false if what was
     * asked for cannot be done.
     */
    private function newPassword(): string|false|null
    {
        $given = $this->option('password');

        if ($given !== null && $this->option('ask-password')) {
            $this->components->error('Pass either --password or --ask-password, not both.');

            return false;
        }

        if ($given !== null) {
            return $given;
        }

        if (! $this->option('ask-password')) {
            return null;
        }

        $asked = $this->secret('New password');

        if ($asked === null || trim($asked) === '') {
            $this->components->error('No password given.');

            return false;
        }

        return $asked;
    }
}
