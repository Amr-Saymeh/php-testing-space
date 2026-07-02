<?php

namespace Dev\PhpTraining\Traits;

trait Logger {
    public static function log($message) {
        echo "\n[LOG]: " . $message ;
    }
}