<?php

declare(strict_types=1);

use App\Grade;
use App\GradeSheet;
use App\Observers\AuditLogger;
use App\Observers\DeansListChecker;
use App\Observers\ParentSmsNotifier;
use App\Observers\StudentEmailNotifier;

// Load classes from the src folder.
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/src/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$sheet = new GradeSheet('IPT10', 'BSIT-3A', '1st Sem 2026-2027');

$email = new StudentEmailNotifier();
$sms = new ParentSmsNotifier();
$dean = new DeansListChecker();
$log = new AuditLogger();

$sheet->attach($email);
$sheet->attach($sms);
$sheet->attach($dean);
$sheet->attach($log);

$sheet->post(new Grade('22-0411', 'Juan Dela Cruz', 1.50));
$sheet->post(new Grade('22-0587', 'Maria Santos', 3.25));

// The student asked to stop the emails, so detach that observer.
echo "\n-- email notifier detached --\n";
$sheet->detach($email);

$sheet->post(new Grade('22-0613', 'Paolo Reyes', null));

echo "\nAudit log has " . count($log->lines()) . " entries.\n";
echo "Not qualified for Dean's List: " . implode(', ', $dean->disqualified()) . "\n";
