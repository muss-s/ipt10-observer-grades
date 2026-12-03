<?php

declare(strict_types=1);

namespace App;

interface Observer
{
    public function update(GradeSheet $sheet, Grade $grade): void;
}
