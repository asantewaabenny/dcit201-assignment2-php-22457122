<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('22457122', '  Ama Mensah  ');
echo "Record: {$record->studentId} {$record->getName()}" . PHP_EOL;

show('Add DCIT 201 = 82', $record->addScore('DCIT 201', 82));
show('Add DCIT 203 = 76.5', $record->addScore('DCIT 203', 76.5));
show('Add MATH 223 = 64', $record->addScore('MATH 223', 64));
show('Add DCIT 205 = 105', $record->addScore('DCIT 205', 105));
show('Add DCIT 201 again', $record->addScore('DCIT 201', 90));
show('Add dcit201 (bad format)', $record->addScore('dcit201', 70));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
