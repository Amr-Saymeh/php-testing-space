<?php
require __DIR__ . '/vendor/autoload.php';
use Dev\PhpTraining\Models\Book;
use Dev\PhpTraining\Models\Student;
use Dev\PhpTraining\Models\Loan;
use Dev\PhpTraining\Models\Person;

$ahmed = new Student("Ahmed", 1);
$amr = new Student("Amr", 2);
$book1 = new Book("Tester's Guide", "Abdullah");
$ahmed->borrowBook($book1);
$amr->borrowBook($book1);
$ahmed->returnBook($book1);
$amr->borrowBook($book1);