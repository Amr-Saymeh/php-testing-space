class Student {
    private $name;
    private $id;

    public function __construct($name, $id) {
        $this->name = $name;
        $this->id = $id;
    }

    public function borrowBook($book) {
        echo $this->name . " has borrowed the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".";
    }
    public function returnBook($book) {
        echo $this->name . " has returned the book titled '" . $book->getTitle() . "' by " . $book->getAuthor() . ".";
    }
}