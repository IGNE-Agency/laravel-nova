<?php

declare(strict_types=1);

namespace Igne\Nova\Actions\Concerns;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Http\Requests\NovaRequest;

/**
 * For a Nova action that runs one of the app's action classes: runs() names that class, and the
 * Nova action may run on a model when the Gate allows the class as the ability,
 * $user->can(PublishPost::class, $post), so the action names no ability string. How the Gate
 * decides is up to the app, such as a policy method or a Gate::define() for the class.
 *
 * runs() sets Nova's run callback, so Nova asks the Gate only, not the resource's update
 * permission as it does for an action without one. A later canRun() replaces it.
 *
 * @phpstan-require-extends Action
 */
trait RunsAction
{
    /**
     * Let the action run on a model when the Gate allows the app's action class on it.
     *
     * @param  class-string  $action
     */
    public function runs(string $action): static
    {
        return $this->canRun(static function (NovaRequest $request, mixed $model) use ($action): bool {
            $user = $request->user();

            return $user instanceof Authorizable && $user->can($action, $model);
        });
    }
}
