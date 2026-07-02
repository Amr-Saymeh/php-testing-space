<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Models\Book;
use Dev\PhpTraining\Models\Student;
class Loan {
    private $book;
    private $student;
    private $loanDate;

    public function __construct(Book $book, Student $student, $loanDate) {
        $this->book = $book;
        $this->student = $student;
        $this->loanDate = $loanDate;
    }

    public function getBook() {
        return $this->book;
    }

    public function getStudent() {
        return $this->student;
    }

    public function getLoanDate() {
        return $this->loanDate;
    }
}