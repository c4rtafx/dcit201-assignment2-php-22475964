<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22475964', '  Kofi Acheampong  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

foreach (['DCIT 201' => 88.0, 'MATH 121' => 76.0, 'STAT 111' => 54.0] as $course => $score) {
    echo "Added $course: " . ($record->addScore($course, $score) ? 'yes' : 'no') . "\n";
}
echo 'Above 100 rejected: ' . ($record->addScore('DCIT 202', 101.0) ? 'no' : 'yes') . "\n";
echo 'Duplicate rejected: ' . ($record->addScore('DCIT 201', 75.0) ? 'no' : 'yes') . "\n";
echo 'Bad code rejected: ' . ($record->addScore('dcit201', 60.0) ? 'no' : 'yes') . "\n";
echo 'Course count: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";

foreach (['DCIT 201', 'MATH 121', 'STAT 111', 'DCIT 999'] as $course) {
    echo "$course grade: {$record->getGrade($course)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('12345678', '   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty constructor name rejected: ' . $e->getMessage() . "\n";
}
try {
    $value = $record->scores;
} catch (Error $e) {
    echo 'Private scores blocked: ' . $e->getMessage() . "\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Readonly ID blocked: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo 'Invalid ID rejected: ' . $e->getMessage() . "\n";
}

// Check both ends of the allowed score range and every grade threshold.
$bounds = new StudentRecord('12345678', 'Boundary Test');
if (!$bounds->addScore('DCIT 100', 0.0) || !$bounds->addScore('DCIT 101', 100.0)) {
    throw new RuntimeException('A valid endpoint score was rejected.');
}
if ($bounds->addScore('DCIT 102', -0.1) || $bounds->addScore('DCIT 103', 100.1)) {
    throw new RuntimeException('An out-of-range score was accepted.');
}
if ($bounds->addScore('DCIT 100', 90.0)) {
    throw new RuntimeException('A duplicate course was accepted.');
}
if ($bounds->getGrade('DCIT 100') !== 'F' || $bounds->getGrade('DCIT 101') !== 'A') {
    throw new RuntimeException('Endpoint grade calculation failed.');
}
foreach ([44 => 'F', 45 => 'E', 50 => 'D', 55 => 'D+', 60 => 'C', 65 => 'C+', 70 => 'B', 75 => 'B+', 80 => 'A'] as $score => $grade) {
    $code = sprintf('TEST %03d', $score);
    if (!$bounds->addScore($code, (float) $score) || $bounds->getGrade($code) !== $grade) {
        throw new RuntimeException("Grade boundary failed at $score.");
    }
}
echo "PASS: score range and all grade boundaries\n";

$empty = new StudentRecord('87654321', 'New Student');
if ($empty->getAverage() !== 0.0 || $empty->getCourseCount() !== 0 || $empty->getScore('DCIT 201') !== null) {
    throw new RuntimeException('Empty record behaviour failed.');
}
if ($record->getScore('DCIT 201') !== 88.0 || $record->getCourseCount() !== 3) {
    throw new RuntimeException('Score retrieval or course count is incorrect.');
}
if (abs($record->getAverage() - 72.67) > 0.001) {
    throw new RuntimeException('Average after multiple additions is incorrect.');
}
echo "PASS: empty record, retrieval and average recalculation\n";
