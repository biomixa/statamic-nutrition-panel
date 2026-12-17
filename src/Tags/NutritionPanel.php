<?php

namespace Biomixa\NutritionPanel\Tags;

use Biomixa\NutritionPanel\Nutrition;
use Illuminate\Contracts\Support\Arrayable;
use Statamic\Fields\LabeledValue;
use Statamic\Fields\Value;
use Statamic\Tags\Tags;

class NutritionPanel extends Tags
{
    protected static $handle = 'nutrition_panel';

    /** {{ nutrition_panel }}: the table, or nothing when there are no numbers. */
    public function index(): string
    {
        $nutrition = $this->nutrition();

        return $nutrition === null ? '' : view('nutrition-panel::panel', [
            'nutrition' => $nutrition,
            'caption'   => (string) $this->params->get('caption', 'Nutrition per serving'),
        ])->render();
    }

    /** {{ nutrition_panel:schema }}: a schema.org NutritionInformation object as JSON. */
    public function schema(): string
    {
        $nutrition = $this->nutrition();

        // JSON_HEX_TAG keeps "</script>" in a serving size from closing the script element.
        return $nutrition === null
            ? 'null'
            : json_encode($nutrition->toSchema(), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function nutrition(): ?Nutrition
    {
        // "from" takes any group or array; without it the "nutrition" field of the entry is used.
        $values = $this->params->has('from') ? $this->params->get('from') : $this->context->get('nutrition');
        $values = self::plain($values);
        $values = is_array($values) ? array_map(self::plain(...), $values) : [];

        // Parameters such as calories="210" win over the field.
        foreach (['serving', 'servings', 'calories', ...array_keys(Nutrition::NUTRIENTS)] as $key) {
            if ($this->params->has($key)) {
                $values[$key] = $this->params->get($key);
            }
        }

        return Nutrition::make($values, $this->params->bool('total', (bool) ($values['total'] ?? false)));
    }

    /** Unwraps augmented Statamic values. */
    private static function plain(mixed $value): mixed
    {
        while ($value instanceof Value || $value instanceof LabeledValue) {
            $value = $value->value();
        }

        return $value instanceof Arrayable ? $value->toArray() : $value;
    }
}
