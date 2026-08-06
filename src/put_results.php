<?php

require("resource/icyTowerServerBase.php");

class icyPutResults extends icyTowerServerBase {

    function putResult() {

        $timeInt = $this->getTimeframe("this_week");

        // Update progress
        $currentProgress = $this->connectDB("SELECT progress FROM users WHERE userid=?", [$this->postParams['uid']])[0]['progress'] ?? "{}";
        $progArray = json_decode($currentProgress,true);

        $progArray['times_played'] += 1;
        $progArray['scores'] += $this->postParams['score'];
        $progArray['floors'] += $this->postParams['floor'];
        $progArray['combos'] += $this->postParams['combos'];
        $progArray['jumps'] += $this->postParams['jumps'];

        $this->connectDB("UPDATE users SET progress=? WHERE userid=?", [json_encode($progArray), $this->postParams['uid']]);

        // Update top score
        if ($this->postParams['record'] == "true") {
            $entryExists = $this->connectDB("SELECT * FROM scores WHERE uid=? AND tid=? AND top_recordWhen > ?", [$this->postParams['uid'], $this->postParams['tid'], $timeInt])[0]['uid'] == $this->postParams['uid'];

            if ($entryExists) {
                $topQuery = "UPDATE scores SET top_score=?, top_floor=?, top_combo=?, top_recordWhen=? WHERE uid=? AND tid=?";
            
            } else {
                $topQuery = "INSERT INTO scores (top_score,top_floor,top_combo,top_recordWhen,uid,tid) VALUES (?,?,?,?,?,?)";
            }

            $this->connectDB($topQuery, [$this->postParams['score'], $this->postParams['floor'], $this->postParams['combo'], $this->getServerTime(), $this->postParams['uid'], $this->postParams['tid']]);

        }
    }

}

$main = new icyPutResults();

// Need to not overwrite top score when the entry is over a week old