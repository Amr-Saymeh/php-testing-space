<?php
require __DIR__ . '/vendor/autoload.php';
use Dev\PhpTraining\Models\Book;
use Dev\PhpTraining\Models\Student;
use Dev\PhpTraining\Models\Loan;
use Dev\PhpTraining\Models\Person;

$ahmed = new Student("Ahmed", 1);
$ahmed->speak();
$book1 = new Book("Tester's Guide", "Abdullah");
$ahmed->borrowBook($book1);