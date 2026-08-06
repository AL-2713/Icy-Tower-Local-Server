<?php

require_once("icyTowerServerBase.php");

class userObject extends icyTowerServerBase {

    function __construct($userData) {
        $this->user = array();
        $this->user['userid'] = $userData['userid'];
        $this->user['language'] = $userData['language'] ?? self::default_language;
        $this->user['last_active'] = $userData['last_active'] ?? 0;
        $this->user['coins'] = $userData['coins'] ?? 0;
        $this->user['appearance'] = $userData['appearance'] ?? self::default_appearance;
        $this->user['trophies'] = $userData['trophies'] ?? "";
        $this->user['vip_level'] = $userData['vip_level'] ?? 0;
        
        $progObj = $userData['progress'] ?? "{}";
        $progObj = json_decode($progObj,true);
        $this->user['progress']['combos'] = $progObj['combos'] ?? 0;
        $this->user['progress']['floors'] = $progObj['floors'] ?? 0;
        $this->user['progress']['jumps'] = $progObj['jumps'] ?? 0;
        $this->user['progress']['scores'] = $progObj['scores'] ?? 0;
        $this->user['progress']['times_played'] = $progObj['times_played'] ?? 0;
        $this->user['progress']['times_started'] = $progObj['times_started'] ?? 0;
        $this->user['progress']['challenges_won'] = $progObj['challenges_won'] ?? 0;
        $this->user['progress']['challenges_lost'] = $progObj['challenges_lost'] ?? 0;

        $towerObj = $userData['towers'] ?? "[]";
        $this->user['towers'] = json_decode($towerObj,true);

        $itemsObj = $userData['items'] ?? "[]";
        $this->user['items'] = json_decode($itemsObj,true);

        $login_streak = $userData['login_streak'] ?? "{}";
        $login_streak = json_decode($login_streak,true);
        $this->user['login_streak']['streak_int'] = $login_streak['streak_int'] ?? 0;
        $this->user['login_streak']['last_day'] = $login_streak['last_day'] ?? "";
    }

    function asArray() {
        return $this->user;
    }


}