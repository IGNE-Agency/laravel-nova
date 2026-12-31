<?php

declare(strict_types=1);

namespace Igne\Nova\Fields;

use Laravel\Nova\Fields\Repeater;
use Laravel\Nova\Fields\SupportsDependentFields;

/**
 * Nova's Repeater, able to depend on another field with dependsOn(), which
 * Nova's own Repeater can't: its form component lacks the mixin that syncs a
 * field when the fields it depends on change. The package's
 * dependent-repeater-field script adds that component. maxRows() stops the
 * form adding rows past a limit. Like a Repeater, it is only on forms.
 */
final class DependentRepeater extends Repeater
{
    use SupportsDependentFields;

    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'dependent-repeater-field';

    /**
     * Let the form add at most the given number of rows, or any number for
     * null. The field's validation rules still have to refuse more.
     *
     * @return $this
     */
    public function maxRows(?int $rows): static
    {
        return $this->withMeta(['maxRows' => $rows]);
    }
}
