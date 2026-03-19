<?php

declare(strict_types=1);

namespace URLCV\RejectedCandidateTimeWastedCalculator\Laravel;

use App\Tools\Contracts\ToolInterface;

class RejectedCandidateTimeWastedCalculatorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'rejected-candidate-time-wasted-calculator';
    }

    public function name(): string
    {
        return 'Rejected Candidate Time Wasted Calculator';
    }

    public function summary(): string
    {
        return 'See how many hours you\'ve spent on job applications that went nowhere — with stage breakdowns, what-if scenarios, and shareable results.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Rejected Candidate Time Wasted Calculator

Job hunting is a job in itself. This calculator helps you visualise exactly how much time you're pouring into applications that never progress — and where you can claw some of it back.

### Quick mode (3 inputs)

Enter the number of roles you've applied for, the average time per application, and your rejection/ghosting rate. The tool instantly shows total hours spent on applications that didn't lead anywhere.

### Detailed mode

Break your per-application time into stages: CV tailoring, cover letter writing, form filling, assessments, and follow-up admin. See which stage is your biggest time sink.

### What-if scenarios

Use sliders to test "what if my rejection rate was lower?" or "what if I spent less time per application?" and see the hours you'd save instantly.

### Opportunity cost

Optionally enter your hourly value to translate wasted time into a money figure.

### Shareable results

Copy a summary to paste into social media, or share a URL that preserves your exact inputs so others can see the same scenario.

> This is an estimate to help you reflect on your job search — not a judgement. Everyone's situation is different.
MD;
    }

    public function categories(): array
    {
        return ['career', 'productivity'];
    }

    public function tags(): array
    {
        return ['job-search', 'applications', 'time-wasted', 'rejection', 'ghosting', 'calculator'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'rejected-candidate-time-wasted-calculator::rejected-candidate-time-wasted-calculator';
    }

    public function rateLimitPerMinute(): int
    {
        return 60;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 85;
    }
}
