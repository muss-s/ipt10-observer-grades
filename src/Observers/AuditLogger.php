<?php

declare(strict_types=1);

namespace App\Observers;

use App\Grade;
use App\GradeSheet;
use App\Observer;

final class AuditLogger implements Observer
{
    /** @var string[] */
    private array $lines = [];

    public function update(GradeSheet $sheet, Grade $grade): void
    {
        $line = sprintf(
            '%s %s-%s %s %s',
            $sheet->term,
            $sheet->subjectCode,
            $sheet->section,
            $grade->studentNo,
            $grade->display(),
        );
        $this->lines[] = $line;
        echo "  log   -> {$line}\n";
    }

    /** @return string[] */
    public function lines(): array
    {
        return $this->lines;
    }
}
