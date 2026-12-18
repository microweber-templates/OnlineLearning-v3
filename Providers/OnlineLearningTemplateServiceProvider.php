<?php

namespace Templates\OnlineLearning\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class OnlineLearningTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'OnlineLearning';

    protected string $moduleNameLower = 'onlinelearning';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $name = '';
            try {
                if (function_exists('template_name')) {
                    $name = strtolower((string) template_name());
                }
            } catch (\Throwable $e) {
                $name = '';
            }
            if ($name === 'onlinelearning') {
                $view->with('disable_header', true);
                $view->with('disable_footer', true);
            }
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
