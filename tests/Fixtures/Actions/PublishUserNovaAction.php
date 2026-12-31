<?php

declare(strict_types=1);

namespace Igne\Nova\Tests\Fixtures\Actions;

use Igne\Nova\Actions\Concerns\RunsAction;
use Laravel\Nova\Actions\Action;

/**
 * A Nova action that runs {@see PublishUser}.
 */
final class PublishUserNovaAction extends Action
{
    use RunsAction;

    protected function action(): string
    {
        return PublishUser::class;
    }
}
