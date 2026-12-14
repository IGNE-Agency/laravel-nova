<?php

declare(strict_types=1);

namespace Igne\Nova\Fields;

use Carbon\CarbonInterface;
use Illuminate\Config\Repository as Config;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;

/**
 * Nova's DateTime field, shown as people write a date, such as "1 juli 2026
 * 14:00", in the user's language and timezone ({@see Nova::resolveUserTimezone()})
 * instead of Nova's numeric format. Forms keep Nova's date and time picker, and
 * a display callback of the field's own wins.
 */
final class ReadableDateTime extends DateTime
{
    /**
     * Carbon's localized format for the date and time: "1 juli 2026 14:00" in
     * Dutch, "July 1, 2026 2:00 PM" in English.
     */
    public const string ISO_FORMAT = 'LLL';

    /**
     * @param  array<string, mixed>|object  $resource
     */
    #[\Override]
    public function resolveForDisplay($resource, ?string $attribute = null): void
    {
        $this->displayCallback ??= self::format(...);

        parent::resolveForDisplay($resource, $attribute);
    }

    /**
     * Format the attribute's date, or nothing when it holds none.
     */
    private static function format(mixed $value): ?string
    {
        if (! $value instanceof CarbonInterface) {
            return null;
        }

        $timezone = Nova::resolveUserTimezone(app(NovaRequest::class))
            ?? app(Config::class)->string('app.timezone', 'UTC');

        return $value->copy()
            ->setTimezone($timezone)
            ->locale(app()->getLocale())
            ->isoFormat(self::ISO_FORMAT);
    }
}
