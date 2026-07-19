<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function () {
        $this->seed(RoleSeeder::class);
        Redis::connection()->flushdb();
    })
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Bangun payload update Telegram (pesan grup) untuk keperluan test, dengan
 * override yang di-merge ke dalam struktur dasar.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function telegramUpdate(array $overrides = []): array
{
    $base = [
        'update_id' => random_int(1, 999999999),
        'message' => [
            'message_id' => random_int(1, 999999),
            'from' => [
                'id' => 111222333,
                'is_bot' => false,
                'first_name' => 'Budi',
                'username' => 'budi_s',
            ],
            'chat' => [
                'id' => -1001234567890,
                'title' => 'Tim Operasional',
                'username' => 'tim_operasional',
                'type' => 'supergroup',
            ],
            'date' => now()->timestamp,
            'text' => 'Halo semua',
            'entities' => [],
        ],
    ];

    return array_replace_recursive($base, $overrides);
}

/**
 * Buat entity "mention" Telegram yang menunjuk ke substring "@username" di $text.
 *
 * @return array<string, mixed>
 */
function mentionEntity(string $text, string $usernameWithAt): array
{
    return [
        'type' => 'mention',
        'offset' => mb_strpos($text, $usernameWithAt),
        'length' => mb_strlen($usernameWithAt),
    ];
}
