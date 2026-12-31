<?php

declare(strict_types=1);

use Igne\Nova\Tests\Fixtures\Actions\PublishUser;
use Igne\Nova\Tests\Fixtures\Actions\PublishUserNovaAction;
use Igne\Nova\Tests\Fixtures\User;
use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Http\Requests\NovaRequest;

/**
 * A request by the user, for the action's authorization check.
 */
function requestBy(?User $user): NovaRequest
{
    $request = NovaRequest::create('/nova-api/users/action');
    $request->setUserResolver(static fn (): ?User => $user);

    return $request;
}

beforeEach(function (): void {
    Gate::define(PublishUser::class, static fn (User $user, User $target): bool => $target->name !== 'Locked' && $user->name === 'Editor');
});

it('runs when the gate allows the action class on the model', function (): void {
    $editor = User::factory()->create(['name' => 'Editor']);
    $target = User::factory()->create();

    expect((new PublishUserNovaAction)->authorizedToRun(requestBy($editor), $target))->toBeTrue();
});

it('does not run when the gate denies the action class on the model', function (): void {
    $editor = User::factory()->create(['name' => 'Editor']);
    $locked = User::factory()->create(['name' => 'Locked']);
    $reader = User::factory()->create(['name' => 'Reader']);

    expect((new PublishUserNovaAction)->authorizedToRun(requestBy($editor), $locked))->toBeFalse()
        ->and((new PublishUserNovaAction)->authorizedToRun(requestBy($reader), User::factory()->create()))->toBeFalse();
});

it('does not run for a guest', function (): void {
    expect((new PublishUserNovaAction)->authorizedToRun(requestBy(null), User::factory()->create()))->toBeFalse();
});

it('still applies a canRun callback', function (): void {
    $editor = User::factory()->create(['name' => 'Editor']);
    $action = (new PublishUserNovaAction)->canRun(static fn (): bool => false);

    expect($action->authorizedToRun(requestBy($editor), User::factory()->create()))->toBeFalse();
});
