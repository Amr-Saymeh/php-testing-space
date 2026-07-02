<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Models\Book;
use Dev\PhpTraining\Traits\Logger;
class Student extends Person {

    public function __construct($name, $id) {
        parent::__construct($name, $id);
    }

    public function borrowBook(Book $book) {
        Logger::log("Student " . $this->getName() . " borrowed the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".");
    }

    public function returnBook(Book $book) {
        Logger::log("Student " . $this->getName() . " has returned the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".");
    }
}