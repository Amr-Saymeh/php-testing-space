<?php

namespace Dev\PhpTraining\Models;
use Dev\PhpTraining\Traits\Logger;
use Dev\PhpTraining\Interfaces\Printable;
abstract class Person implements Printable {
    private $name;
    private $id;

    public function __construct($name, $id) {
        $this->name = $name;
        $this->id = $id;
        Logger::log("Person created: " . $this->name . " with ID " . $this->id);
    }
    
    public function getName() {
        return $this->name;
    }
    public function getId() {
        return $this->id;
    }
    public function speak() {
        echo "\nHello, my name is " . $this->getName() . " and my ID is " . $this->getId() . ".";
    }
    public function print() {
        echo "\nName: " . $this->getName() . ", ID: " . $this->getId();
    }
}