<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();

$content->col1()->field('location_link')->label('Location Link')->type('string');
$content->col1()->field('address')->label('Address')->type('string');
$content->col2()->field('phone')->label('Phone')->type('string');
$content->col3()->field('map_link')->label('Map Link')->type('string');

return $content();
