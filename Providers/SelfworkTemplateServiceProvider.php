<?php

namespace Templates\Selfwork\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class SelfworkTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Selfwork';

    protected string $moduleNameLower = 'selfwork';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
