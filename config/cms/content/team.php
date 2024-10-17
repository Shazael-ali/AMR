<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();

$content->local()->field('position')->label('Position')->type('string');
$content->col2()->field('linkedin')->label('Linkedin')->type('string');

$content->col3()->field('image')->label('Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);

return $content();
