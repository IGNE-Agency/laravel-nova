# Fields and filters

## EnumBadge

`Igne\Nova\Fields\EnumBadge` is Nova's Badge field for an enum attribute. The enum gives every case its label and colour, so no case can be missing from the mapping, which makes Nova's Badge throw when the page renders.

```php
EnumBadge::make(__('Status'), 'status', InvitationStatus::class),
```

The attribute can also be a callable; it returns the case's value.

### Options

The enum implements `Igne\Nova\Fields\Contracts\BadgeEnum`, which only asks for a label. Every other option is an interface on the enum; leave it out and its default applies.

| Option | Add to the enum | Without it |
|--------|-----------------|------------|
| Label | `BadgeEnum`, `label()` (required) | — |
| Label from the translations | `use TranslatesBadgeLabel;` instead of writing `label()` | — |
| One of Nova's colours per case | `HasBadgeType`, `badgeType()` returns a `BadgeType` | Every case in the info colour |
| Own CSS classes per case | `HasBadgeClasses`, `badgeClasses()`; wins over `HasBadgeType` | Nova's colours |

```php
use Igne\Nova\BadgeType;
use Igne\Nova\Fields\Concerns\TranslatesBadgeLabel;
use Igne\Nova\Fields\Contracts\BadgeEnum;
use Igne\Nova\Fields\Contracts\HasBadgeType;

enum InvitationStatus: string implements BadgeEnum, HasBadgeType
{
    use TranslatesBadgeLabel;

    case PENDING = 'pending';
    case ACCEPTED = 'accepted';

    public function badgeType(): BadgeType
    {
        return match ($this) {
            self::PENDING => BadgeType::INFO,
            self::ACCEPTED => BadgeType::SUCCESS,
        };
    }
}
```

`TranslatesBadgeLabel` reads the key `enums.{enum in snake case}.{value}`, here `enums.invitation_status.pending`, so the app's `lang/en/enums.php` holds:

```php
return [
    'invitation_status' => [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
    ],
];
```

`label()` has the same signature as `HasLabel` in igne-agency/laravel-permissions, so a role or space enum can implement both.

For brand colours instead of Nova's four, `badgeClasses()` returns the classes:

```php
public function badgeClasses(): string
{
    return 'text-brand-700 bg-brand-100';
}
```

Load the CSS for such classes with the package's [assets](panel.md#assets).

### Empty and unknown values

An empty value shows "Unknown" in the info colour, so the badge can back a nullable column, and the field's filter lists every case and "Unknown".

A value that is not a case, such as a row still holding a case the enum has since dropped, throws an `EnumBadgeException` that names the enum and its cases. Add the case back or migrate those rows. An enum that does not implement `BadgeEnum` throws the same exception when the field is made.

## ReadableDateTime

`Igne\Nova\Fields\ReadableDateTime` is Nova's DateTime field, shown as people write a date, such as "1 juli 2026 14:00" or "July 1, 2026 2:00 PM", instead of Nova's numeric format. It uses the user's language and the timezone Nova resolves for them ([Localization](localization.md)), so set `IgneNova::resolveTimezoneUsing()` to show dates in each user's own timezone.

```php
ReadableDateTime::make(__('Sent at'), 'sent_at')->sortable()->exceptOnForms(),
```

Forms keep Nova's date and time picker, and a `displayUsing()` of the field's own wins. An empty value shows nothing.

## CreatedWithin

`Igne\Nova\Filters\CreatedWithin` filters records on a timestamp within the last days: "Today", "Last 7 days" and "Last 30 days" by default. "Last 7 days" is today and the six days before it.

```php
public function filters(NovaRequest $request): array
{
    return [
        new CreatedWithin,                                       // created_at, today / 7 / 30 days
        new CreatedWithin('sent_at', [7, 14, 30], __('Sent')),   // another column, windows and name
    ];
}
```

Its key includes the column, so one resource can filter on several columns with it. For a from–to range, use Nova's own filter on a date field: `Date::make(__('Created at'), 'created_at')->filterable()`.

## DependentRepeater

`Igne\Nova\Fields\DependentRepeater` is Nova's Repeater that can depend on another field with `dependsOn()`, which Nova's own Repeater can't: its form component never syncs. The package's script, on by default as `assets.dependent_repeater` ([Assets](assets.md)), adds the form component that does. Like a Repeater, the field is only on forms.

`maxRows()` sets the most rows the form may add: the add button hides once the rows reach it. It only limits the form, so keep a `max` rule on the field. Set it in the `dependsOn()` callback when the limit follows the other field:

```php
DependentRepeater::make(__('Options'), 'options')
    ->repeatables([QuestionOptionRepeatable::make()])
    ->asHasMany(QuestionOption::class)
    ->dependsOn('question_type', function (DependentRepeater $field, NovaRequest $request, FormData $formData): void {
        $questionType = QuestionType::tryFrom($formData->string('question_type')->toString());

        if ($questionType?->hasOptions() !== true) {
            $field->hide();

            return;
        }

        $field->maxRows($questionType->settings()->maxOptions);
    })
    ->rules(['nullable', 'array', 'max:10']);
```

The rows filled in stay when the field syncs, and a hidden field sends no rows.
