<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('lets an unverified account back in without email', function () {
    $user = User::factory()->unverified()->create(['email' => 'maintainer@example.test']);

    DB::table('password_reset_tokens')->insert([
        'email' => $user->email,
        'token' => Hash::make('whatever'),
        'created_at' => now(),
    ]);

    $this->artisan('user:restore-access', ['email' => $user->email])
        ->assertSuccessful();

    expect($user->refresh()->email_verified_at)->not->toBeNull()
        ->and(DB::table('password_reset_tokens')->where('email', $user->email)->count())->toBe(0);
});

it('sets the password when one is given', function () {
    $user = User::factory()->unverified()->create();

    $this->artisan('user:restore-access', [
        'email' => $user->email,
        '--password' => 'a-known-password',
    ])->assertSuccessful();

    expect(Hash::check('a-known-password', $user->refresh()->password))->toBeTrue();
});

it('leaves the password alone when none is given', function () {
    $user = User::factory()->unverified()->create();
    $before = $user->password;

    $this->artisan('user:restore-access', ['email' => $user->email])
        ->assertSuccessful();

    expect($user->refresh()->password)->toBe($before);
});

it('signs the account out everywhere so no half-finished check survives', function () {
    $user = User::factory()->unverified()->create();

    DB::table('sessions')->insert([
        'id' => 'stale-session',
        'user_id' => $user->id,
        'payload' => base64_encode(serialize([])),
        'last_activity' => now()->timestamp,
    ]);

    $this->artisan('user:restore-access', ['email' => $user->email])
        ->assertSuccessful();

    expect(DB::table('sessions')->where('user_id', $user->id)->count())->toBe(0);
});

it('keeps existing sessions when asked to', function () {
    $user = User::factory()->unverified()->create();

    DB::table('sessions')->insert([
        'id' => 'live-session',
        'user_id' => $user->id,
        'payload' => base64_encode(serialize([])),
        'last_activity' => now()->timestamp,
    ]);

    $this->artisan('user:restore-access', [
        'email' => $user->email,
        '--keep-sessions' => true,
    ])->assertSuccessful();

    expect(DB::table('sessions')->where('user_id', $user->id)->count())->toBe(1);
});

it('says so rather than touching an account it cannot find', function () {
    $this->artisan('user:restore-access', ['email' => 'nobody@example.test'])
        ->assertFailed();
});

it('refuses both ways of giving a password at once', function () {
    $user = User::factory()->unverified()->create();
    $before = $user->password;

    $this->artisan('user:restore-access', [
        'email' => $user->email,
        '--password' => 'one-way',
        '--ask-password' => true,
    ])->assertFailed();

    expect($user->refresh()->password)->toBe($before)
        ->and($user->email_verified_at)->toBeNull();
});

it('clears what a stuck maintainer is waiting on and leaves them able to work', function () {
    $admin = User::factory()->unverified()->admin()->create();

    DB::table('password_reset_tokens')->insert([
        'email' => $admin->email,
        'token' => Hash::make('never-delivered'),
        'created_at' => now(),
    ]);

    $this->artisan('user:restore-access', ['email' => $admin->email])
        ->assertSuccessful();

    expect($admin->refresh()->email_verified_at)->not->toBeNull()
        ->and(DB::table('password_reset_tokens')->where('email', $admin->email)->count())->toBe(0);

    $this->actingAs($admin)
        ->get(route('admin.road-flags'))
        ->assertOk();
});
