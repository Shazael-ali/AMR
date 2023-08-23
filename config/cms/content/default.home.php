<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);
$setting->local()->field("banner_title")->label("Banner Title")->type("string");
$setting->local()->field("banner_subtitle")->label("Banner Subtitle")->type("string");
$setting->local()->field("listings_title")->label("Listings Title")->type("string");
$setting->local()->field("listings_light_text")->label("Listings Light Text")->type("string");
$setting->local()->field("assessment_title")->label("Assessment Title")->type("string");
$setting->local()->field("assessment_description")->label("Assessment Description")->type("text");
$setting->local()->field("assessment_light_text")->label("Assessment Light Text")->type("string");
$setting->local()->field("insights_title")->label("Insights Title")->type("string");
$setting->local()->field("insights_light_text")->label("Insights Light Text")->type("string");
$setting->local()->field("about_title")->label("About Title")->type("string");
$setting->local()->field("about_description")->label("About description")->type("text");
$setting->local()->field("about_light_text")->label("About Light Text")->type("string");
$setting->local()->field("partners_title")->label("Partners Title")->type("string");
$setting->local()->field("partners_light_text")->label("Partners Light Text")->type("string");
$setting->local()->field("subscribe_title")->label("Subscribe Title")->type("string");
$setting->local()->field("subscribe_subtitle")->label("Subscribe Subtitle")->type("string");
$setting->col1()->field('banner_image')->label('Banner Image')->type('image')->prop("accept", ['image/jpeg', 'image/png'])->prop("crop", true);
$setting->col2()->field('assessment_image')->label('Assessment Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col2()->field('about_image')->label('About Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col3()->field('partners')->label('Partners')->type('gallery')->prop("accept",  ['image/jpeg', 'image/png']);

return $setting();
