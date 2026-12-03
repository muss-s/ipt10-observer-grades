# IPT10 Midterm - Observer Pattern in PHP

Sample code for my midterm research article on the Observer pattern.

When an instructor posts a grade, `GradeSheet` (the subject) notifies four observers:

- `StudentEmailNotifier` - emails the student
- `ParentSmsNotifier` - texts the parent if the grade is not a pass
- `DeansListChecker` - removes the student from Dean's List candidates if the grade is worse than 2.50 or INC
- `AuditLogger` - writes a log line

The emails and texts are only printed, not really sent.

## How to run

Needs PHP 8.1 or later.

```
git clone https://github.com/muss-s/ipt10-observer-grades.git
cd ipt10-observer-grades
php run.php
```

## Expected output

```
[IPT10] posted 1.50 for Juan Dela Cruz
  email -> 22-0411: your IPT10 grade is 1.50 (PASSED)
  log   -> 1st Sem 2026-2027 IPT10-BSIT-3A 22-0411 1.50
[IPT10] posted 3.25 for Maria Santos
  email -> 22-0587: your IPT10 grade is 3.25 (FAILED)
  sms   -> parent of Maria Santos: IPT10 is FAILED
  dean  -> 22-0587 removed from Dean's List candidates
  log   -> 1st Sem 2026-2027 IPT10-BSIT-3A 22-0587 3.25

-- email notifier detached --
[IPT10] posted INC for Paolo Reyes
  sms   -> parent of Paolo Reyes: IPT10 is INC
  dean  -> 22-0613 removed from Dean's List candidates
  log   -> 1st Sem 2026-2027 IPT10-BSIT-3A 22-0613 INC

Audit log has 3 entries.
Not qualified for Dean's List: 22-0587, 22-0613
```

## Diagram

`diagrams/fig2_post_grade_sequence.png` is the sequence diagram (Figure 2 in the paper).
The source file is `diagrams/fig2_post_grade_sequence.svg`.

Remus Aimiel Marasigan - BSIT 3A
