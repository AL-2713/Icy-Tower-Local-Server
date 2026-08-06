<?php

require("resource/icyTowerServerBase.php");

class icyGetResults extends icyTowerServerBase {

    function getResults() {

        $this->initResults($this->postParams['uid'], $this->postParams['tid'], $this->postParams['when'], $this->postParams['amount'], $this->postParams['order'], "get");

    }

}

$main = new icyGetResults();