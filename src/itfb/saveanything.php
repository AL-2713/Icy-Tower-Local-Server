<?php

ini_set('display_errors', '1');

class icySaveAnything {

    function __construct() {

        $fileLocation = dirname($_SERVER['SCRIPT_FILENAME']) . "/" . $_GET['file'];
        $fileDir = implode('/', explode('/', $fileLocation, -1)) . "/";

        if (!file_exists($fileDir)) {
            mkdir($fileDir, 0777, true);
        }
        
        file_put_contents($fileLocation, file_get_contents('php://input'));

        die("success");

    }

}

$main = new icySaveAnything();