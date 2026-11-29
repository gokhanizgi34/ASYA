<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

#[Signature('automation:midnight')]
#[Description('Gece yarısı haber alımını başlatır')]
class RunMidnightEditorialAutomation extends Command
{
    public function handle(): int
    {
        Artisan::call('news:import');
        $this->line(Artisan::output());

        return self::SUCCESS;
    }
}
