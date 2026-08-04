<?php

namespace John Pardo\DashboardUi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \John Pardo\DashboardUi\DashboardUi
 */
class DashboardUi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \John Pardo\DashboardUi\DashboardUi::class;
    }
}
