<?php

namespace Dev\PhpTraining\Models;

abstract class Person {
    private $name;
    private $id;
    public function getName() {
        return $this->name;
    }
    public function getId() {
        return $this->id;
    }
    public function speak() {
        echo "Hello, my name is " . $this->getName() . " and my ID is " . $this->getId() . ".";
    }
}