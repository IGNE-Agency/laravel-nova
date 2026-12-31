<?php

declare(strict_types=1);

use Igne\Nova\Fields\DependentRepeater;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Http\Requests\NovaRequest;

/**
 * Serialize an options repeater that shows, at most 10 rows, only for a
 * "choice" type, as the form syncs it with the given type.
 *
 * @return array<string, mixed>
 */
function syncedOptionsRepeater(string $type): array
{
    $request = NovaRequest::create('/nova-api/questions/creation-fields', 'PATCH', ['type' => $type]);
    app()->instance(NovaRequest::class, $request);

    return DependentRepeater::make('Options', 'options')
        ->dependsOn('type', static function (DependentRepeater $field, NovaRequest $request, FormData $formData): void {
            if ($formData->string('type')->toString() !== 'choice') {
                $field->hide();

                return;
            }

            $field->maxRows(10);
        })
        ->applyDependsOn($request)
        ->jsonSerialize();
}

it('uses the dependent repeater form component and names the field it depends on', function (): void {
    $field = syncedOptionsRepeater('choice');

    expect($field['component'])->toBe('dependent-repeater-field')
        ->and(array_keys($field['dependsOn']))->toBe(['type']);
});

it('follows the field it depends on, with the most rows the form may add', function (string $type, bool $visible, ?int $maxRows): void {
    $field = syncedOptionsRepeater($type);

    expect($field['visible'])->toBe($visible)
        ->and($field['maxRows'] ?? null)->toBe($maxRows);
})->with([
    'shown, at most 10 rows' => ['choice', true, 10],
    'hidden' => ['text', false, null],
]);
