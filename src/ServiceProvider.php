<?php

namespace Biomixa\NutritionPanel;

use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $tags = [Tags\NutritionPanel::class];

    protected $viewNamespace = 'nutrition-panel';
}
