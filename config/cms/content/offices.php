<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();

$content->col1()->field('location_link')->label('Location Link')->type('string');
$content->col1()->field('address')->label('Address')->type('string');

return $content();
