<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();
$content->local()->field('features')->label('Features')->type('string');
$content->local()->field('type_location')->label('Type and Location')->type('string');
$content->local()->field('description')->label('Description')->type('text');
$content->local()->field('listing_date')->label('Listing Date')->type('string');

return $content();
