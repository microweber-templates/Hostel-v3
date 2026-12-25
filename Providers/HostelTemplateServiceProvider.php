<?php

namespace Templates\Hostel\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class HostelTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Hostel';

    protected string $moduleNameLower = 'hostel';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
