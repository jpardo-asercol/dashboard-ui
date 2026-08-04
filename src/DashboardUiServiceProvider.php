<?php

namespace John Pardo\DashboardUi;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use John Pardo\DashboardUi\Commands\DashboardUiCommand;

class DashboardUiServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('dashboard-ui')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_dashboard_ui_table')
            ->hasCommand(DashboardUiCommand::class);
    }
}
