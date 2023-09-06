<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(5);
$setting->local()->field("value_title")->label("Value Title")->type("string");
$setting->local()->field("Value_description")->label("Value description")->type("text");
return $setting();
