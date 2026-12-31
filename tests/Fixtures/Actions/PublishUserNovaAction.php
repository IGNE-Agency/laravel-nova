<?php

declare(strict_types=1);

namespace Igne\Nova\Tests\Fixtures\Actions;

use Igne\Nova\Actions\Concerns\RunsAction;
use Igne\Nova\Tests\Fixtures\User;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

/**
 * A Nova action that runs {@see PublishUser}: it renames each user it runs on to "Published".
 */
final class PublishUserNovaAction extends Action
{
    use RunsAction;

    public function __construct()
    {
        $this->runs(PublishUser::class);
    }

    /**
     * @param  Collection<int, User>  $models
     */
    public function handle(ActionFields $fields, Collection $models): void
    {
        $models->each(static fn (User $user): bool => $user->update(['name' => 'Published']));
    }
}
