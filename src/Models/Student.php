<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Models\Book;
use Dev\PhpTraining\Traits\Logger;
class Student extends Person {

    public function __construct($name, $id) {
        parent::__construct($name, $id);
    }

    public function borrowBook(Book $book) {
        if (!$book->isAvailable) {
            Logger::log("The book titled '" . $book->getTitle() . "is currently not available for borrowing.");
            return;
        }
        Logger::log("Student " . $this->getName() . " borrowed the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".");
        $book->isAvailable = false;
    }

    public function returnBook(Book $book) {
        Logger::log("Student " . $this->getName() . " has returned the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".");
        $book->isAvailable = true;
    }
}