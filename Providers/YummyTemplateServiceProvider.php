<?php

namespace Templates\Yummy\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class YummyTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Yummy';

    protected string $moduleNameLower = 'yummy';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $view->with('disable_header', true);
            $view->with('disable_footer', true);
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
