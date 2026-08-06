<?php

ini_set('display_errors', '1');

require_once('userObject.php');

class icyTowerServerBase {

    const DB_FILE = "icyTower.db";

    const default_language = "english";
    const default_appearance = "MALE,hairBoyFringe|haircolorBrown|skinLight|noseCat|trouserBlueJeans|shirtBlackVest|hatBlueCap";

    const DB_TABLES = [
        'CREATE TABLE IF NOT EXISTS "users" ("userid" INTEGER,"language" TEXT,"last_active" INTEGER,"coins" INTEGER,"appearance" TEXT,"trophies" TEXT, "progress" TEXT, "towers" TEXT, "items" TEXT, "login_streak" TEXT, "vip_level" INTEGER)',
        'CREATE TABLE IF NOT EXISTS "scores" ("tid" INTEGER,"uid" INTEGER,"top_score" INTEGER,"top_floor" INTEGER,"top_combo" INTEGER,"top_recordWhen" INTEGER)'];

    
    
    function __construct() {
        $requestData = explode(":",$_REQUEST['data']);
        parse_str(base64_decode($requestData[1]), $this->postParams);

        $requestFunction = $this->postParams['do'];

        $this->response = simplexml_load_string("<response/>");
        $this->response->addAttribute("request", $requestFunction); // Used for testing

        if (!in_array($requestFunction,get_class_methods($this))) {
            $this->response->addAttribute("server_message", "Function not supported");
            $this->response->addAttribute("status", "error");
        
        } else {
            $this->$requestFunction();
        }


        die($this->response->asXML());

    }

    function connectDB($query, $params = []) {
		
		if (!file_exists(self::DB_FILE)) {
			$this->initDatabase(self::DB_FILE);
		}
		
		$db = new PDO('sqlite:' . self::DB_FILE);
		$statement = $db->prepare($query);
		$statement->execute($params);
		$result = $statement->fetchAll(PDO::FETCH_NAMED);
		return $result;
	}

    function initDatabase($dbFile) {
		
		$db = new PDO('sqlite:' . $dbFile);
		
		foreach (self::DB_TABLES as $tableQuery) {
            $statement = $db->prepare($tableQuery);
		    $statement->execute();
        }
		
		
	}


    // Load a user from the database
    // If a user that has the specified userid does not exist, create them and return their data
    function loadUser($userid) {
        $userExists = $this->connectDB("SELECT * FROM users WHERE userid=?", [$userid])[0]['userid'] == $userid;

        if (!$userExists) {
            $this->connectDB("INSERT INTO users (userid,language,appearance,last_active,coins) VALUES(?,?,?,?,?)", [$userid, self::default_language, self::default_appearance, 0, 0]);
        }

        $userData = $this->connectDB("SELECT * FROM users WHERE userid=?", [$userid])[0];
        $userObj = new userObject($userData);

        return $userObj->asArray();
    }


    function initResults($uid, $tid, $timeFrame, $limit = 99, $order = "floor", $format = "get") {
        
        $timeInt = $this->getTimeframe($timeFrame);
        
        // Init tid value
        if ($tid == 0) {
            $tidQuery = "tid IS NOT ?";
        
        } else {
            $tidQuery = "tid=?";
        }

        // Init specific xml location
        switch($format) {
            case "get":
                $results = $this->response;
                break;
            
            case "preload":
                $results = $this->response->addChild("results");
                break;
        }

        $query = "SELECT * FROM scores WHERE uid=? AND $tidQuery AND top_recordWhen > ? ORDER BY ? DESC LIMIT ?";
        $resultData = $this->connectDB($query, [$uid, $tid, $timeInt, "top_".$order, $limit]);
        
        foreach ($resultData as $entry) {
            $post = $results->addChild("entry");
            $post->addAttribute("uid", $entry['uid']);
            $post->addAttribute("tid", $entry['tid']);
            $post->addAttribute("when", $timeFrame);
            $post->addAttribute("score", $entry['top_score']);
            $post->addAttribute("floor", $entry['top_floor']);
            $post->addAttribute("combo", $entry['top_combo']);
        }
    }


    function getServerTime() {
        return strtotime("+30 days", time());
    }

    function getTimeframe($timeFrameString) {

        switch($timeFrameString) {
            case "all_time":
                $timeInt = 0;
                break;
            
            case "this_week":
            case "last_week":
                $timeInt = $this->getServerTime() - 604800;
                break;
                
        }
        return $timeInt;
    }


}