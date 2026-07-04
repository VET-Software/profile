<?php

// Create a class
class Student
{
    // Properties
    public $name;
    public $age;

    // Method
    public function display()
    {
        echo "Student Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
    }
}

// Create an object
$student1 = new Student();

// Assign values
$student1->name = "kayal";
$student1->age = 30;

// Call the method
$student1->display();

?>