<?php

namespace Biomixa\NutritionPanel;

/**
 * Amounts per serving, percent Daily Values and schema.org output.
 */
class Nutrition
{
    /**
     * key => [label, unit, Daily Value or null, indent, schema.org property or null]
     *
     * Daily Values for adults and children 4 and older:
     * 21 CFR 101.9(c)(8)(iv) and (c)(9). Protein has no percent here, because
     * the rule bases it on an amount corrected for protein quality.
     */
    public const NUTRIENTS = [
        'fat'          => ['Total fat', 'g', 78, 0, 'fatContent'],
        'saturatedfat' => ['Saturated fat', 'g', 20, 1, 'saturatedFatContent'],
        'transfat'     => ['Trans fat', 'g', null, 1, 'transFatContent'],
        'cholesterol'  => ['Cholesterol', 'mg', 300, 0, 'cholesterolContent'],
        'sodium'       => ['Sodium', 'mg', 2300, 0, 'sodiumContent'],
        'carbohydrate' => ['Total carbohydrate', 'g', 275, 0, 'carbohydrateContent'],
        'fiber'        => ['Dietary fiber', 'g', 28, 1, 'fiberContent'],
        'sugars'       => ['Total sugars', 'g', null, 1, 'sugarContent'],
        'addedsugars'  => ['Added sugars', 'g', 50, 2, null],
        'protein'      => ['Protein', 'g', null, 0, 'proteinContent'],
        'vitamind'     => ['Vitamin D', 'mcg', 20, 0, null],
        'calcium'      => ['Calcium', 'mg', 1300, 0, null],
        'iron'         => ['Iron', 'mg', 18, 0, null],
        'potassium'    => ['Potassium', 'mg', 4700, 0, null],
    ];

    /** @var array<string, float> */
    public readonly array $amounts;
    public readonly ?float $calories;
    public readonly string $serving;
    public readonly string $servings;

    public function __construct(array $values, bool $total = false)
    {
        $this->serving  = self::text($values['serving'] ?? null);
        $this->servings = self::text($values['servings'] ?? null);

        // With $total the numbers describe the whole recipe, not one serving.
        $divisor = 1.0;
        if ($total === true) {
            $divisor = self::number($this->servings) ?? 0.0;
            if ($divisor <= 0) {
                throw new \InvalidArgumentException('Nutrition totals need a number of servings above 0');
            }
        }

        $calories = self::number($values['calories'] ?? null);
        $this->calories = $calories === null ? null : $calories / $divisor;

        $amounts = [];
        foreach (array_keys(self::NUTRIENTS) as $key) {
            $value = self::number($values[$key] ?? null);
            if ($value !== null) {
                $amounts[$key] = $value / $divisor;
            }
        }
        $this->amounts = $amounts;
    }

    /** Null when there is nothing to show or recipe totals cannot be divided. */
    public static function make(mixed $values, bool $total = false): ?self
    {
        if (!is_array($values) || ($total && !(self::number($values['servings'] ?? null) > 0))) {
            return null;
        }

        $nutrition = new self($values, $total);

        return $nutrition->isEmpty() ? null : $nutrition;
    }

    /** Lists and maps are skipped, not cast to a string. */
    private static function text(mixed $value): string
    {
        return is_scalar($value) ? trim((string)$value) : '';
    }

    /** Accepts 1.5, "1.5" and "1,5"; empty, negative, other text or a list gives null. */
    public static function number(mixed $value): ?float
    {
        if (!is_scalar($value)) {
            return null;
        }
        $value = str_replace(',', '.', trim((string)$value));
        return is_numeric($value) && $value >= 0 ? (float)$value : null;
    }

    public static function format(float $value): string
    {
        $value = $value >= 10 ? round($value) : round($value, 1);
        return number_format($value, fmod($value, 1.0) === 0.0 ? 0 : 1);
    }

    public static function percent(string $key, float $amount): ?string
    {
        $daily = self::NUTRIENTS[$key][2] ?? null;
        if ($daily === null) {
            return null;
        }
        $percent = (int)round(100 * $amount / $daily);
        return $percent === 0 && $amount > 0 ? '<1%' : $percent . '%';
    }

    public function isEmpty(): bool
    {
        return $this->calories === null && $this->amounts === [];
    }

    /** @return list<array{key: string, label: string, amount: string, percent: string|null, indent: int}> */
    public function rows(): array
    {
        $rows = [];
        foreach ($this->amounts as $key => $amount) {
            [$label, $unit, , $indent] = self::NUTRIENTS[$key];
            $rows[] = [
                'key'     => $key,
                'label'   => $label,
                'amount'  => self::format($amount) . ' ' . $unit,
                'percent' => self::percent($key, $amount),
                'indent'  => $indent,
            ];
        }
        return $rows;
    }

    /** A schema.org NutritionInformation node, to be used inside your Recipe. */
    public function toSchema(): array
    {
        $schema = ['@type' => 'NutritionInformation'];
        if ($this->serving !== '') {
            $schema['servingSize'] = $this->serving;
        }
        if ($this->calories !== null) {
            $schema['calories'] = self::format($this->calories) . ' calories';
        }
        foreach ($this->amounts as $key => $amount) {
            [, $unit, , , $property] = self::NUTRIENTS[$key];
            if ($property !== null) {
                $schema[$property] = self::format($amount) . ' ' . $unit;
            }
        }
        return $schema;
    }
}
