<?php

require("resource/icyTowerServerBase.php");

class embedCon extends icyTowerServerBase {

    function __construct() {
        $this->postData = json_decode(file_get_contents('php://input'),true);

        if ($this->postData['functionName'] == "addCoins") {
            $this->addCoins($this->postData['uid']);
        }

    }

    function addCoins($uid) {
        $response = array();

        $this->connectDB("UPDATE users SET coins = coins + ?, vip_level=? WHERE userid=?", [500,1,$uid]);

        $response['actionDone'] = true;

        die(json_encode($response));
    }

}

$main = new embedCon();