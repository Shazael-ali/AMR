<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();

$content->col1()->field('price')->label('Price (AED)')->type('string');
$content->col2()->field('size')->label('Size (sqft)')->type('string');
$content->col3()->field('community')->label('Community')->type('string');
$content->col3()->field('listingType')->label('Listing Type')->type('string');
$content->col3()->field('bedRooms')->label('Bed Rooms')->type('string');

$content->col1()->field('propertyType')->label('Property Type')->type('string');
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
$content->col2()->field('priceType')->label('Price Type (RENT)')->type('string');
$content->col3()->field('deposit')->label('Deposit (RENT)')->type('string');

$content->col1()->field('occupancy')->label('Occupancy (Availability Status)')->type('string');
$content->col2()->field('buildYear')->label('Build Year')->type('string');
$content->col3()->field('totalFloor')->label('Total Floor')->type('string');

$content->col1()->field('parking')->label('Parking')->type('string');
$content->col2()->field('bathrooms')->label('Bathrooms')->type('string');
$content->col3()->field('location')->label('Location (Longitude, Latitude for Map)')->type('string');

$content->col1()->field('video')->label('Video')->type('file')->prop("accept",  ['video/mp4', 'video/webm']);
$images = $setting->repeater("images");
$content->col2()->field("images")->label("Images")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $images->field("image")->label("Image")->type("image")->prop("accept", "images/jpg")->prop("crop", true)->toArray()
    ]
]);
$content->col3()->field('photos')->label('Photos')->type('string');
$content->col3()->field('developer')->label('Developer')->type('string');
$content->col3()->field('developerLogo')->label('Developer Logo')->type('image')->prop("accept", ['image/jpeg', 'image/png']);

return $content();
