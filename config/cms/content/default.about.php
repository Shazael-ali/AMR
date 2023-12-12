<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);
$setting->local()->field("banner_title")->label("Banner Title")->type("string");
$setting->local()->field("banner_subtitle")->label("Banner Subtitle")->type("string");
$setting->local()->field("head_title")->label("Head Title")->type("string");
$setting->local()->field("head_subtitle")->label("Head Subtitle")->type("text");
$setting->local()->field("mission_title")->label("Mission Title")->type("string");
$setting->local()->field("mission_description")->label("Mission description")->type("text");
$setting->local()->field("vision_title")->label("Vision Title")->type("string");
$setting->local()->field("vision_description")->label("Vision description")->type("text");
$setting->local()->field("amr_borders_title")->label("AMR borders title")->type("string");
$setting->local()->field("amr_borders_description")->label("AMR Borders description")->type("text");


$setting->col1()->field('banner_image')->label('Banner Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col1()->field("brochure")->label("Brochure")->type("file")->prop("accept", '.pdf');
$setting->col2()->field('mission_image')->label('Mission Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col2()->field('vision_image')->label('Vision Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col2()->field('map_image')->label('Map Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col3()->field('values_image')->label('Value Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col3()->field('values_image_mobile')->label('Value Image Mobile')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col3()->field('brochure_image')->label('Brochure Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);

return $setting();
