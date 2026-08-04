<?php

namespace John Pardo\DashboardUi\Commands;

use Illuminate\Console\Command;

class DashboardUiCommand extends Command
{
    public $signature = 'dashboard-ui';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
