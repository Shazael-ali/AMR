<?php

use app\enums\ContentStatus;
use app\lib\cms\ContentType;
use app\models\TypeList;

$content = new ContentType();

$content->linked();

$content->col1()->field('price')->label('Price (AED)')->type('string');
$content->col2()->field('size')->label('Size (sqft)')->type('string');
$content->col2()->field('plotsize')->label('Plot Size (sqft)')->type('string');

$content->col3()->field('community')->label('Community')->type('string');
$content->col3()->field('region')->label('Region')->type('string');
$content->col3()->field('listingType')->label('Listing Type')->type('string');
$content->col3()->field('bedRooms')->label('Bed Rooms')->type('string');

$content->col1()->field('propertyType')->label('Property Type')->type('string');
$content->col1()->field('propertyType')->label('propertyType')->type('select')->prop("options", fn () => array_map(function ($propertyType) {
    return [
        'value' => $propertyType->label,
        'label' => $propertyType->value,
    ];
}, TypeList::find()->where(['in', 'type', 'commercials,residentials'])->where(['status' => 'accepted'])->all()));



$content->col2()->field('completionStatus')->label('Completion Status (SELL)')->type('string');
$content->col3()->field('rentExpiry')->label('Rent Expiry (SELL)')->type('string');

$content->col1()->field('agentName')->label('Agent Name')->type('string');
$content->col2()->field('agentEmail')->label('Agent Email')->type('string');
$content->col3()->field('agentPhone')->label('Agent Phone')->type('string');

$content->col1()->field('agentAvatar')->label('Agent Avatar')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$content->col2()->field('serviceCharge')->label('Service Charge (SELL)')->type('string');
$content->col3()->field('acCharge')->label('Ac Charge (SELL)')->type('string');

// $content->col1()->field('hasMortgage')->label('Has Mortgage (SELL)')->type('hidden');
$content->col1()->field('cheques')->label('Cheques (RENT)')->type('string');
$content->col2()->field('priceType')->label('Price Type (RENT) and optional for SEll')->type('string');
$content->col3()->field('deposit')->label('Deposit (RENT)')->type('string');

$content->col1()->field('occupancy')->label('Occupancy (Availability Status)')->type('string');
$content->col2()->field('buildYear')->label('Build Year')->type('string');
$content->col3()->field('totalFloor')->label('Total Floor')->type('string');

$content->col1()->field('parking')->label('Parking')->type('string');
$content->col2()->field('bathrooms')->label('Bathrooms')->type('string');
$content->col3()->field('location')->label('Location (Latitude, Longitude for Map)')->type('string');
$content->col3()->field('lat')->label('Lat)')->type('string');
$content->col3()->field('lng')->label('Lng)')->type('string');

//$content->col1()->field('video')->label('Video')->type('file')->prop("accept",  ['video/mp4', 'video/webm']);
$images = $setting->repeater("images");
$content->col2()->field("images")->label("Images")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $images->field("image")->label("Image")->type("image")->prop("accept", "images/jpg")->prop("crop", true)->toArray()
    ]
]);
$content->col3()->field('photos')->label('Photos')->type('string');
$content->col3()->field('amenities')->label('Amenities')->type('string');
$content->col3()->field('developer')->label('Developer')->type('string');
$content->col3()->field('developerLogo')->label('Developer Logo')->type('image')->prop("accept", ['image/*']);

$floorPlans = $setting->repeater("floorPlans");
$content->col1()->field("floorPlans")->label("Floor Plans ( OFF-PLAN )")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $floorPlans->field("rooms")->label("Room")->type("string")->toArray()
    ],
    [
        $floorPlans->field("planImages")->label("Plan Images")->type("string")->toArray()
    ]
]);


$content->col2()->field('firstInstallment')->label('First Installment in % (OFF_PLAN)')->type('string');
$content->col2()->field('underConstruction')->label('Under Construction in % (OFF_PLAN)')->type('string');
$content->col2()->field('OnHandOver')->label('On Hand Over in % (OFF_PLAN)')->type('string');
$content->col2()->field('PostHandOver')->label('Post Hand Hover in % (OFF_PLAN)')->type('string');

$content->col3()->field('handoverTime')->label('Handover Time (OFF_PLAN)')->type('string');
$content->col3()->field('totalUnits')->label('Total Units (OFF_PLAN)')->type('string');

$content->col1()->field('maxSize')->label('Max Size (OFF_PLAN)')->type('string');
$content->col1()->field('minSize')->label('Min Size (OFF_PLAN)')->type('string');

$content->col2()->field('bedroomMin')->label('Bedroom Min (OFF_PLAN)')->type('string');
$content->col2()->field('bedroomMax')->label('Medroom Max (OFF_PLAN)')->type('string');
$content->col3()->field('serviceCharge')->label('Service Charge (OFF_PLAN)')->type('string');
$content->col3()->field('bannerImage')->label('Banner Image (OFF_PLAN + optional)')->type('image')->prop("accept", ['image/jpeg']);

$content->col2()->field('link1')->label('First link')->type('string');
$content->col2()->field('link2')->label('Second link')->type('string');
$content->col2()->field('link3')->label('third link')->type('string');

$content->col3()->field('brochure')->label('Brochure (OFF_PLAN)')->type('file')->prop("accept",  ['application/pdf']);
$nearbyLocations = $setting->repeater("nearbyLocations");
$content->col2()->field("nearbyLocations")->label("Nearby Locations")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $nearbyLocations->field("location")->label("Location")->type("string")->toArray()
    ],
    [
        $nearbyLocations->field("distance")->label("Distance")->type("string")->toArray()
    ]
]);
return $content();
