<?php

namespace App\Console\Commands;

use App\Services\MonthlyLuckyDrawService;
use Illuminate\Console\Command;
use RuntimeException;

class RunMonthlyLuckyDraw extends Command
{
    protected $signature = 'lucky-draw:monthly';

    protected $description = 'Create the first-of-month lucky draw or settle the last-of-month draw.';

    public function handle(MonthlyLuckyDrawService $service): int
    {
        try {
            $result = $service->runMonthlyTasks(now());
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        if ($result['created'] > 0) {
            $this->info('Created the monthly lucky draw.');
        }
        if ($result['settled_draws'] > 0) {
            $this->info('Completed ' . $result['settled_draws'] . ' monthly draw(s) and announced ' . $result['winners'] . ' winner(s).');
        }

        return self::SUCCESS;
    }
}
