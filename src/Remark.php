<?php

declare(strict_types=1);

namespace App;

enum Remark: string
{
    case Passed = 'PASSED';
    case Failed = 'FAILED';
    case Incomplete = 'INC';

    public static function fromGrade(?float $value): self
    {
        if ($value === null) {
            return self::Incomplete;
        }

        return $value <= 3.00 ? self::Passed : self::Failed;
    }
}
