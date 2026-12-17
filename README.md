# Nutrition Panel for Statamic

Nutrition facts for recipe entries. Authors fill in a ready-made fieldset, and one tag prints the table with percent Daily Values. A second tag gives you the same numbers as schema.org data.

## Features

- A fieldset with calories and 14 nutrients that you import into any blueprint
- A switch for recipe totals: the addon divides them by the number of servings
- Semantic table markup with a caption and row headers, no JavaScript
- A `NutritionInformation` object for your Recipe JSON-LD
- A Blade view you can override

## Installation

```
composer require biomixa/nutrition-panel
```

Made for Statamic 5 and 6. Tested on Statamic 6.44.

## Add the fields

Import the fieldset in your recipe blueprint:

```yaml
fields:
  -
    import: 'nutrition-panel::nutrition'
```

This adds one group field called `nutrition`.

## Print the table

```antlers
{{ nutrition_panel }}
{{ nutrition_panel caption="Per bowl" }}
```

Nothing is printed when there are no numbers, or when recipe totals have no number of servings.

Numbers kept somewhere else can be passed in, as an array or one by one:

```antlers
{{ nutrition_panel :from="my_group_field" }}
{{ nutrition_panel serving="1 cup" calories="210" fat="7.8" sodium="575" }}
```

Keys: `serving`, `servings`, `total`, `calories`, `fat`, `saturatedfat`, `transfat`, `cholesterol`, `sodium`, `carbohydrate`, `fiber`, `sugars`, `addedsugars`, `protein`, `vitamind`, `calcium`, `iron`, `potassium`.

## Structured data

```antlers
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Recipe",
  "name": {{ title | to_json }},
  "nutrition": {{ nutrition_panel:schema }}
}
</script>
```

## Styling

No CSS is loaded. `resources/css/example.css` is a small starting point. To change the markup, copy `resources/views/panel.blade.php` from this package to `resources/views/vendor/nutrition-panel/panel.blade.php` in your site.

## What it is not

This table is for recipes and articles. It is not a packaged food label, and it does not follow the FDA layout or rounding steps. Percentages use the US Daily Values for adults and children 4 and older (21 CFR 101.9). Protein has no percentage, because the rule needs a protein quality correction. Labels are in English.

MIT license. Made by BIOMIXA with AI assistance.
