<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Models\Book;
class Student {
    private $name;
    private $id;

    public function __construct($name, $id) {
        $this->name = $name;
        $this->id = $id;
    }

    public function borrowBook(Book $book) {
        echo $this->name . " has borrowed the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".";
    }
    public function returnBook(Book $book) {
        echo $this->name . " has returned the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".";
    }
}