<?php

declare(strict_types=1);

namespace Igne\Nova\Actions\Concerns;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Http\Request;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Http\Requests\NovaRequest;

/**
 * For a Nova action that runs one of the app's action classes: it may run on a model when the
 * Gate allows that class as the ability, $user->can(PublishPost::class, $post), so the action
 * names no ability string. How the Gate decides is up to the app, such as a policy method or a
 * Gate::define() for the class.
 *
 * A callback given to canRun() still applies, on top of the Gate.
 *
 * @phpstan-require-extends Action
 */
trait RunsAction
{
    /**
     * The app's action class this Nova action runs.
     *
     * @return class-string
     */
    abstract protected function action(): string;

    /**
     * @param  mixed  $model
     */
    public function authorizedToRun(Request $request, $model): bool
    {
        $user = $request->user();

        return $this->authorizedToRunAction = $user instanceof Authorizable
            && $user->can($this->action(), $model)
            && ($this->runCallback === null || ($request instanceof NovaRequest && ($this->runCallback)($request, $model)));
    }
}
