<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 1: Encapsulation test
require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22477158', '  Patrick Kwakye  ');
echo "STUDENT ACADEMIC RECORD\n========================\n";
echo 'Student: ' . $record->getName() . "\n";
echo 'Valid DCIT 201 score: ' . ($record->addScore('DCIT 201', 85.5) ? 'accepted' : 'rejected') . "\n";
echo 'Valid MATH 123 score: ' . ($record->addScore('MATH 123', 74.0) ? 'accepted' : 'rejected') . "\n";
echo 'Score above 100: ' . ($record->addScore('DCIT 202', 105.0) ? 'accepted' : 'rejected') . "\n";
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90.0) ? 'accepted' : 'rejected') . "\n";
echo 'Bad course code: ' . ($record->addScore('dcit201', 60.0) ? 'accepted' : 'rejected') . "\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . "\n";
echo 'MATH 123 grade: ' . $record->getGrade('MATH 123') . "\n";
echo 'Missing course grade: ' . $record->getGrade('STAT 101') . "\n";
echo 'Course count: ' . $record->getCourseCount() . "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . "\n";
}
try {
    /** @phpstan-ignore-next-line Intentional access test: private property. */
    echo $record->scores;
} catch (Error $e) {
    echo "Private scores access rejected: " . $e->getMessage() . "\n";
}
try {
    $record->studentId = '12345678';
} catch (Error $e) {
    echo "Readonly student ID change rejected: " . $e->getMessage() . "\n";
}
