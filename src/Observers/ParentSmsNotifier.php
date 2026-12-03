<?php

declare(strict_types=1);

namespace App\Observers;

use App\Grade;
use App\GradeSheet;
use App\Observer;
use App\Remark;

final class ParentSmsNotifier implements Observer
{
    public function update(GradeSheet $sheet, Grade $grade): void
    {
        // Parents only get a text when the grade is not a pass.
        if ($grade->remark === Remark::Passed) {
            return;
        }

        echo "  sms   -> parent of {$grade->studentName}: {$sheet->subjectCode} is {$grade->remark->value}\n";
    }
}
