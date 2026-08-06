<?php

require("resource/icyTowerServerBase.php");

class icyChallenges extends icyTowerServerBase {

    function getChallenges() {
        $chall = $this->response->addChild("challenges");

    }


}

$main = new icyChallenges();