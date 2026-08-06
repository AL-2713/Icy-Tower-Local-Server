<?php

require("resource/icyTowerServerBase.php");

class icyTransactions extends icyTowerServerBase {

    function purchaseTower() {
        $userData = $this->loadUser($this->postParams['uid']);
        $towerArray = $userData['towers'];
        $towerIdString = $this->postParams['tid'];
        $towerCost = $this->postParams['cost'];

        if (!in_array($towerIdString, $towerArray) && $userData['coins'] >= $towerCost) {
            $towerArray[] = $towerIdString;
            $this->connectDB("UPDATE users SET towers=?, coins = coins - ? WHERE userid=?", [json_encode($towerArray), $towerCost, $this->postParams['uid']]);

            $this->response->addAttribute("status", "ok");
            $this->response->addChild("result", "1");
        }


    }

    function purchaseItem() {
        $userData = $this->loadUser($this->postParams['uid']);
        $userItems = $userData['items'];
        $item = $this->postParams['item'];
        $cost = $this->postParams['cost'];

        if (!in_array($item, $userItems) && $userData['coins'] >= $cost) {
            $userItems[] = $item;
            $this->connectDB("UPDATE users SET items=?, coins = coins - ? WHERE userid=?", [json_encode($userItems), $cost, $this->postParams['uid']]);

            $this->response->addAttribute("status", "ok");
            $this->response->addChild("result", "1");
        }

    }

}

$main = new icyTransactions();