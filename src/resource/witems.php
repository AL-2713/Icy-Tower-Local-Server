<?php

// Contains 

trait witems {

    /* Status:
        - hidden (hide in the shop for anyone)
        - fan (display only for fan users)
        - new (Display the star icon in the shop)
        - nobuy (hide in the shop if the user does not have it)
    */

    // The file _itemReference.txt has all the item ids
    // All prices are templates, as actual price data is missing

    function witemData() {
        $items = array();
        $response = "";

        $globalCost = 10;

        $items["hatUncleSam"] = "_" . "=" . $globalCost;
        $items["hairAfro"] = "_" . "=" . $globalCost;
        $items["hairJungle"] = "_" . "=" . $globalCost;
        $items["hatBrain"] = "_" . "=" . $globalCost;
        $items["hatFez"] = "_" . "=" . $globalCost;
        $items["hatFishhat"] = "_" . "=" . $globalCost;
        $items["hatHASACap"] = "_" . "=" . $globalCost;
        $items["hatHarold"] = "_" . "=" . $globalCost;
        $items["hatSantaHat"] = "_" . "=" . $globalCost;
        $items["shirtAstronaut"] = "_" . "=" . $globalCost;
        $items["shirtDave"] = "_" . "=" . $globalCost;
        $items["shirtRobot"] = "_" . "=" . $globalCost;
        $items["shirtSkeleton"] = "_" . "=" . $globalCost;

        foreach ($items as $itemName => $itemVal) {
            $response .= $itemName . "=" . $itemVal . ",";
        }
        $response = rtrim($response,",");

        return base64_encode($response);


    }


}