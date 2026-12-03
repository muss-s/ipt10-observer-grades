<?php

declare(strict_types=1);

namespace App;

final class Grade
{
    public readonly Remark $remark;

    public function __construct(
        public readonly string $studentNo,
        public readonly string $studentName,
        public readonly ?float $value,
    ) {
        $this->remark = Remark::fromGrade($value);
    }

    public function display(): string
    {
        return $this->value === null ? 'INC' : number_format($this->value, 2);
    }
}
