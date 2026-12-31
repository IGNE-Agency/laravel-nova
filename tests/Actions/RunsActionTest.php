<?php

declare(strict_types=1);

use Igne\Nova\Tests\Fixtures\Actions\PublishUser;
use Igne\Nova\Tests\Fixtures\User;
use Illuminate\Support\Facades\Gate;

beforeEach(function (): void {
    // The resource's own update permission is denied, so only the Gate check on the action class
    // can let the action run.
    Gate::policy(User::class, DeniesUpdates::class);
    Gate::define(PublishUser::class, static fn (User $user, User $target): bool => $user->name === 'Editor' && $target->name !== 'Locked');
});

/**
 * Denies every update, as a resource whose records are never edited.
 */
final class DeniesUpdates
{
    public function viewAny(): bool
    {
        return true;
    }

    public function view(): bool
    {
        return true;
    }

    public function update(): bool
    {
        return false;
    }
}

function runPublishUser(User $target): void
{
    test()->postJson('/nova-api/articles/action?action=publish-user-nova-action', ['resources' => $target->getKey()]);
}

it('runs when the gate allows the action class on the model, whatever the resource allows', function (): void {
    $target = User::factory()->create(['name' => 'Anna']);

    $this->actingAs(User::factory()->create(['name' => 'Editor']));
    runPublishUser($target);

    expect($target->fresh()?->name)->toBe('Published');
});

it('does not run when the gate denies the action class on the model', function (): void {
    $locked = User::factory()->create(['name' => 'Locked']);
    $target = User::factory()->create(['name' => 'Anna']);

    $this->actingAs(User::factory()->create(['name' => 'Editor']));
    runPublishUser($locked);
    $this->actingAs(User::factory()->create(['name' => 'Reader']));
    runPublishUser($target);

    expect($locked->fresh()?->name)->toBe('Locked')
        ->and($target->fresh()?->name)->toBe('Anna');
});
