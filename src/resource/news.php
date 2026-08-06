<?php

// * Text grabed from this video, some of it is cut off so it isn't complete https://www.youtube.com/watch?v=Js0DwiISO4k
// The rest of the news enties without an * are custom

trait news {

    function getSubNews() {
        $subNewsData = array();
        $subNewsData[] = array("header"=>"Weekly Tournament", "body"=>"Stay on top for the whole week to win those medals!", "image"=>""); // *
        $subNewsData[] = array("header"=>"Daily Logins", "body"=>"Don't forget to login each day for bonus coins!", "image"=>"");
        $subNewsData[] = array("header"=>"Costumes", "body"=>"Check out the wardrobe for more cosmetics!", "image"=>"");
        $subNewsData[] = array("header"=>"Trophy Room", "body"=>"Remember to check the trophy room for what trophies you can earn!", "image"=>"");

        return $subNewsData[array_rand($subNewsData,1)];

    }

    function getMainNews() {
        $mainNewsData = array();
        $mainNewsData[] = array("header"=>"Balloons!", "body"=>"YES! A new FREE game for iOS and Android - Balloony Land! Match and pop endlessly satisfying combos right and squeaky balloons. Click the banners!", "image"=>""); // *
        $mainNewsData[] = array("header"=>"Swedish Support", "body"=>"The game is now playable in Swedish!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/swedish.jpg");
        $mainNewsData[] = array("header"=>"German Support", "body"=>"The game is now playable in German!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/german.jpg");
        $mainNewsData[] = array("header"=>"Danish Support", "body"=>"The game is now playable in Danish!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/danish.jpg");
        $mainNewsData[] = array("header"=>"Norwegian Support", "body"=>"The game is now playable in Norwegian!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/norwegian.png");
        $mainNewsData[] = array("header"=>"Western Tower", "body"=>"Earn enough coins to buy the Western tower!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/western_tower.jpg");
        $mainNewsData[] = array("header"=>"Disco Tower", "body"=>"Check out the Disco tower! A groovy place to endlessly jump!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/disco_tower.jpg");
        $mainNewsData[] = array("header"=>"New caps", "body"=>"Check out the Wardrobe for new caps added to the shop!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/caps.jpg");
        $mainNewsData[] = array("header"=>"Fishy!", "body"=>"Go to the wardrobe shop and get eaten by a fish!!", "image"=>"http://imgs3.plinga.de.s3.amazonaws.com/icytower/flash/images/ads/news/fishhat.jpg");

        return $mainNewsData[array_rand($mainNewsData,1)];
    
    }

}





