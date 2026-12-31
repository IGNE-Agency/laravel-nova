# Actions

## Run an app action class

A Nova action often runs one of the app's own action classes, such as `App\Actions\PublishPost`. With `RunsAction`, the Nova action names that class once and may run on a model when the Gate allows the class as the ability:

```php
use App\Actions\PublishPost as PublishPostAction;
use Igne\Nova\Actions\Concerns\RunsAction;
use Laravel\Nova\Actions\Action;

final class PublishPost extends Action
{
    use RunsAction;

    protected function action(): string
    {
        return PublishPostAction::class;
    }

    public function handle(ActionFields $fields, Collection $models): ActionResponse
    {
        $models->each(fn (Post $post): Post => app(PublishPostAction::class)->handle($post));

        return ActionResponse::message(__('The post has been published.'));
    }
}
```

Per model the check is `$user->can(PublishPostAction::class, $post)`, so the action holds no ability string. The app decides how the Gate answers for the class: with [igne-agency/laravel-permissions](https://github.com/IGNE-Agency/laravel-permissions) the policy method `publishPost()` decides, or else the class's permission, and without it a `Gate::define(PublishPostAction::class, ...)` does. A guest never runs it.

A callback given to `canRun()` still applies, on top of the Gate. `handle()` stays in the action, because what an app action needs besides the model differs per action.
