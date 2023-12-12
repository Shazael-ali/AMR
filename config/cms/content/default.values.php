<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(5);
$setting->col1()->field('icon')->label('Icon')->type('image')->prop("accept", ['image/*']);
$setting->local()->field("value_title")->label("Value Title")->type("string");
$setting->local()->field("Value_description")->label("Value description")->type("text");
return $setting();
