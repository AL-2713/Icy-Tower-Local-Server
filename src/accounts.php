<?php

require("resource/icyTowerServerBase.php");
require_once("resource/news.php");
require_once("resource/witems.php");

class icyAccounts extends icyTowerServerBase {

    use witems;
    use news;

    function getAccountData() {
        $userData = $this->loadUser($this->postParams['accountUID']);

        $lastLoginWasToday = date("Y-m-d",$this->getServerTime()) == date("Y-m-d",$userData['last_active']);
        $displayNews = $lastLoginWasToday == false ? "yes" : "no";

        // Init new coins if new coins value is more than 0
        $newCoins = 0;
        $userData['coins'] = $this->initNewCoins($newCoins, $userData['coins']);

        // Init login streak
        $userData['coins'] = $this->initLoginStreak($userData['login_streak'], $userData['coins']);

        $user = $this->response->addChild("user");
        $user->addAttribute("language", $userData['language']);
        $user->addAttribute("last_active", $userData['last_active'] * 1000);
        $user->addAttribute("last_version", "1.0.1");

        //$this->response->addAttribute("free_towers", "[2]");
        
        $this->response->addChild("appearance", $userData['appearance']);
        $this->response->addChild("trophies", $userData['trophies']);
        $this->response->addChild("witems", $this->witemData());

        $progress = $this->response->addChild("progress");
        $progress->addAttribute("uid", $this->postParams['accountUID']);
        $progress->addChild("coins", $userData['coins']);
        $progress->addChild("vip_level", $userData['vip_level']);
        $progress->addChild("times_played", $userData['progress']['times_played']);
        $progress->addChild("times_started", $userData['progress']['times_started']);
        $progress->addChild("scores", $userData['progress']['scores']);
        $progress->addChild("floors", $userData['progress']['floors']);
        $progress->addChild("combos", $userData['progress']['combos']);
        $progress->addChild("jumps", $userData['progress']['jumps']);

        


        // Init news
        $this->initNews($displayNews);

        // Init results for towers
        $this->initResults($this->postParams['uid'], 0, "all_time", 99, "floor", "preload");

        // Init items
        $this->initItems($userData['items']);

        // Init towers
        $this->initTowers($userData['towers']);

        // Update user
        $this->updateProgress($userData['progress']);

    }



    private function initNews($displayNews) {
        $news = $this->response->addChild("news");
        $news->addAttribute("show", $displayNews);

        $mainNewsObj = $this->getMainNews();
        $subNewsObj = $this->getSubNews();

        $subNews = $news->addChild("sub");
        $subNews->addChild("header", $subNewsObj['header']);
        $subNews->addChild("body", $subNewsObj['body']);
        $subNews->addChild("image", $subNewsObj['image']);

        $mainNews = $news->addChild("main");
        $mainNews->addChild("header", $mainNewsObj['header']);
        $mainNews->addChild("body", $mainNewsObj['body']);
        $mainNews->addChild("image", $mainNewsObj['image']);
    }


    private function initItems($itemArray) {
        $items = $this->response->addChild("items");
        foreach ($itemArray as $item) {
            $itemEntry = $items->addChild("item");
            $itemEntry->addAttribute("id", $item);
        }
    }


    private function initTowers($towerArray) {
        $towers = $this->response->addChild("towers");
        foreach ($towerArray as $towerID) {
            $towerEntry = $towers->addChild("tower");
            $towerEntry->addAttribute("tid", $towerID);
        }
    }


    private function initLoginStreak($streakData, $currentCoins) {
        $rewards = [5,10,15,20,25,30,35]; // The game crashes if the reward amount is too high
        $reward = 0;
        $daily = $this->response->addChild("daily");

        $nextDay = date("Y-m-d",strtotime("-1 day", $this->getServerTime())) == $streakData['last_day'];

        if (!$nextDay && date("Y-m-d", $this->getServerTime()) != $streakData['last_day']) {
            $streakData['last_day'] = "";
            $streakData['streak_int'] = 0;
        }

        
        if ($nextDay || $streakData['last_day'] == "") {

            $reward = $rewards[$streakData['streak_int']];

            // Update streak
            $streakData['last_day'] = date("Y-m-d", $this->getServerTime());
            if ($streakData['streak_int'] == 6) {
                $streakData['streak_int'] = 0;
                
            } else {
                $streakData['streak_int'] += 1;
            }
                
            $this->connectDB("UPDATE users SET login_streak=?, coins = coins + ? WHERE userid=?", [json_encode($streakData), $reward, $this->postParams['accountUID']]);

            $daily->addAttribute("r", $reward);
            $daily->addAttribute("n", $rewards[$streakData['streak_int']]);

        }
        return $currentCoins + $reward;
    }


    private function initNewCoins($newCoinsVal, $currentCoins) {
        if ($newCoinsVal > 0) {
            $this->connectDB("UPDATE users SET coins = coins + ? WHERE userid=?", [$newCoinsVal, $this->postParams['accountUID']]);
            $progress->addChild("new_coins", $newCoinsVal);
        }
        return $currentCoins + $newCoinsVal;
    }


    private function updateProgress($currentProgress) {
        $newProgress = $currentProgress;
        $newProgress['times_started'] += 1;
        $this->connectDB("UPDATE users SET last_active=?,progress=? WHERE userid=?", [$this->getServerTime(), json_encode($newProgress), $this->postParams['accountUID']]);
    }


}

$main = new icyAccounts();