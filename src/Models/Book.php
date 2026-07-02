<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Traits\Logger;
class Book {
    private $title;
    private $author;

    public function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
        Logger::log("Book created: " . $this->title . " by " . $this->author);
    }
        public function getTitle() {
        return $this->title;
    }

    public function getAuthor() {
        return $this->author;
    }

    public function displayInfo() {
        echo "Title: " . $this->title . ", Author: " . $this->author;
    }
}