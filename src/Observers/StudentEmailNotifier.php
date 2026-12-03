<?php

declare(strict_types=1);

namespace App\Observers;

use App\Grade;
use App\GradeSheet;
use App\Observer;

final class StudentEmailNotifier implements Observer
{
    public function update(GradeSheet $sheet, Grade $grade): void
    {
        // A real system would send mail here. We just print it.
        echo "  email -> {$grade->studentNo}: your {$sheet->subjectCode} grade is {$grade->display()}"
            . " ({$grade->remark->value})\n";
    }
}
