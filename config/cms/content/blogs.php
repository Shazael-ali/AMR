<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();
$content->col2()->field('thumbnail')->label('Thumbnail')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$content->local()->field('description')->label('Description')->type('string');
$content->local()->field('date')->label('Date')->type('string');

return $content();
