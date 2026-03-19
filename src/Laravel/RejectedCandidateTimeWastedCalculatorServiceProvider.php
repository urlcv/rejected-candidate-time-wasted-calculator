<?php

declare(strict_types=1);

namespace URLCV\RejectedCandidateTimeWastedCalculator\Laravel;

use Illuminate\Support\ServiceProvider;

class RejectedCandidateTimeWastedCalculatorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'rejected-candidate-time-wasted-calculator');
    }
}
