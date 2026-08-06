<?php

require("resource/icyTowerServerBase.php");

class icyGeneral extends icyTowerServerBase {

    function storeEmail() {
        // Response does not matter
        $this->response->addAttribute("server_message", "Loaded server");
    }

    // Update the users language
    function putLanguage() {
        $this->connectDB("UPDATE users SET language=? WHERE userid=?", [$this->postParams['language'], $this->postParams['uid']]);
    }

    // Save trophies
    function putTrophies() {

        $this->connectDB("UPDATE users SET trophies=?, coins= coins + ? WHERE userid=?", [$this->postParams['trophies'], $this->postParams['coins'], $this->postParams['uid']]);

    }

    // Update the users avatar
    function putAppearance() {
        $this->connectDB("UPDATE users SET appearance=? WHERE userid=?", [$this->postParams['appearance'], $this->postParams['uid']]);
    }


}

$main = new icyGeneral();