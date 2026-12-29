<?php
declare(strict_types=1);

/*Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 1 - Encapsulation (Test Suite) 
 */

require_once 'StudentRecord.php';
echo "=== QUESTION 1: STUDENT RECORD ENCAPSULATION TEST ===\n\n";

$student = new StudentRecord("22494970", "Michelle Dzidzor Borlor-Boatrie");
echo "1. Student Record Initialized:\n";
echo " ID: " . $student->studentId . "\n";
echo " Name: " . $student->getName() . "\n\n";

echo "2. Adding Valid Scores:\n";
$validCourses = [
    "DCIT 201" => 85.5,
    "DCIT 203" => 76.0,
    "DCIT 205" => 64.0,
    "MATH 223" => 91.0
];

foreach ($validCourses as $code => $score) {
    $result = $student->addScore($code, $score) ? "true" : "false";
    echo "   Add {$code} ({$score}): {$result}\n";
}
echo "\n";

echo "3. Testing Rejection Rules:\n";

$overScore = $student->addScore("DCIT 207", 105.0) ? "true" : "false";
echo "   Add score > 100 (DCIT 207, 105.0): {$overScore} (Expected: false)\n";

$negScore = $student->addScore("DCIT 207", -10.0) ? "true" : "false";
echo "   Add negative score (DCIT 207, -10.0): {$negScore} (Expected: false)\n";

$duplicate = $student->addScore("DCIT 201", 90.0) ? "true" : "false";
echo "   Add duplicate course (DCIT 201): {$duplicate} (Expected: false)\n";

$badFormat = $student->addScore("dcit201", 80.0) ? "true" : "false";
echo "   Add bad code format ('dcit201'): {$badFormat} (Expected: false)\n\n";

echo "4. Record Summary & Grades:\n";
echo "   Total Courses Added: " . $student->getCourseCount() . "\n";
echo "   Average Score: " . $student->getAverage() . "\n";
echo "   Grade for DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "   Grade for DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "   Grade for DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "   Grade for Unadded Course (DCIT 209): " . $student->getGrade("DCIT 209") . "\n\n";

echo "   Testing Valid Name Update:\n";
$student->setName("Michelle Dzidzor");
echo "   Updated Name: " . $student->getName() . "\n\n";
echo "5. Testing Exception & Error Boundary Violations:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "   Caught expected exception (Empty Name): " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("12345", "Kofi Mensah");
} catch (InvalidArgumentException $e) {
    echo "   Caught expected exception (Invalid ID): " . $e->getMessage() . "\n";
}

try {
    $directScores = $student->scores;
} catch (Throwable $e) {
    echo "   Caught expected error (Private \$scores access): " . $e->getMessage() . "\n";
}

try {
    // @phpstan-ignore-next-line
    $student->studentId = "87654321";
} catch (Throwable $e) {
    echo "   Caught expected error (Readonly \$studentId modification): " . $e->getMessage() . "\n";
}

echo "\n=== END OF QUESTION 1 TEST ===\n";