<?php

declare(strict_types=1);

namespace App;

final class GradeSheet implements Subject
{
    /** @var Observer[] */
    private array $observers = [];

    /** @var array<string, Grade> */
    private array $grades = [];

    public function __construct(
        public readonly string $subjectCode,
        public readonly string $section,
        public readonly string $term,
    ) {
    }

    public function attach(Observer $observer): void
    {
        $this->observers[spl_object_id($observer)] = $observer;
    }

    public function detach(Observer $observer): void
    {
        unset($this->observers[spl_object_id($observer)]);
    }

    public function notify(Grade $grade): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this, $grade);
        }
    }

    public function post(Grade $grade): void
    {
        $this->grades[$grade->studentNo] = $grade;
        echo "[{$this->subjectCode}] posted {$grade->display()} for {$grade->studentName}\n";
        $this->notify($grade);
    }

    public function gradeOf(string $studentNo): ?Grade
    {
        return $this->grades[$studentNo] ?? null;
    }
}
