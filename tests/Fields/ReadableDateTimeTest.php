<?php

declare(strict_types=1);

use Igne\Nova\Fields\ReadableDateTime;
use Igne\Nova\IgneNova;
use Igne\Nova\Tests\Fixtures\User;
use Illuminate\Contracts\Auth\Authenticatable;

beforeEach(function (): void {
    IgneNova::resolveTimezoneUsing(static fn (Authenticatable $user): ?string => $user instanceof User ? $user->timezone : null);
});

function readableDateTime(mixed $value): mixed
{
    $field = ReadableDateTime::make('Sent at', 'created_at');
    $field->resolveForDisplay(User::factory()->make(['created_at' => $value]));

    return $field->displayedAs;
}

it('shows the date as people write it, in the user\'s language and timezone', function (): void {
    $this->serveNova(User::factory()->make(['locale' => 'nl', 'timezone' => 'Europe/Amsterdam']));

    expect(readableDateTime('2026-07-01 12:00:00'))->toBe('1 juli 2026 14:00');
});

it('shows nothing without a date', function (): void {
    $this->serveNova(User::factory()->make());

    expect(readableDateTime(null))->toBeNull();
});

it('leaves a display callback of its own alone', function (): void {
    $this->serveNova(User::factory()->make());

    $field = ReadableDateTime::make('Sent at', 'created_at')->displayUsing(static fn (): string => 'custom');
    $field->resolveForDisplay(User::factory()->make(['created_at' => '2026-07-01 12:00:00']));

    expect($field->displayedAs)->toBe('custom');
});
