<?php

declare(strict_types=1);

namespace App\Observers;

use App\Grade;
use App\GradeSheet;
use App\Observer;

final class DeansListChecker implements Observer
{
    /** @var string[] */
    private array $disqualified = [];

    public function __construct(private readonly float $lowestAllowed = 2.50)
    {
    }

    public function update(GradeSheet $sheet, Grade $grade): void
    {
        if ($grade->value !== null && $grade->value <= $this->lowestAllowed) {
            return;
        }

        $this->disqualified[] = $grade->studentNo;
        echo "  dean  -> {$grade->studentNo} removed from Dean's List candidates\n";
    }

    /** @return string[] */
    public function disqualified(): array
    {
        return $this->disqualified;
    }
}
