<?php
require_once "StudentRecord.php";

try {


    $student = new StudentRecord("12345678", "Desmond Ofori");

    echo "<h2>STUDENT ACADEMIC RECORD</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br>";

    echo "<h3>Adding Valid Course Scores</h3>";

    echo "DCIT 201: ";
    var_dump($student->addScore("DCIT 201", 85.0));

    echo "<br>DCIT 203: ";
    var_dump($student->addScore("DCIT 203", 76.0));

    echo "<br>MATH 223: ";
    var_dump($student->addScore("MATH 223", 68.0));

    echo "<h3>Testing Invalid Scores</h3>";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 205", 110.0));

    echo "<br>Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90.0));

    echo "<br>Bad course code: ";
    var_dump($student->addScore("dcit201", 80.0));

    echo "<h3>Academic Summary</h3>";

    echo "Total Courses: " . $student->getCourseCount() . "<br>";

    echo "Average Score: " . $student->getAverage() . "<br>";

    echo "<h3>Course Grades</h3>";

    echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "<br>";

    echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "<br>";

    echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "<br>";

    echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "<br>";

    echo "<h3>Individual Course Score</h3>";

    echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "<br>";


    echo "<h3>Testing Encapsulation</h3>";

    try {

        $student->setName("");

    } catch (InvalidArgumentException $e) {

        echo "Empty name rejected: " . $e->getMessage() . "<br>";

    }

    $scoresProperty = new ReflectionProperty(StudentRecord::class, "scores");

    if ($scoresProperty->isPrivate()) {
        echo "Private scores cannot be accessed outside the class.<br>";
    }

    $studentIdProperty = new ReflectionProperty(StudentRecord::class, "studentId");

    if ($studentIdProperty->isReadOnly()) {
        echo "Student ID cannot be changed because it is readonly.<br>";
    }

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();

}
