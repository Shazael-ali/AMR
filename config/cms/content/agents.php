<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();

$content->col1()->field('whatsapp_link')->label('Whatsapp Link')->type('string');
$content->col1()->field('phone')->label('Phone')->type('string');
$content->col2()->field('profile_pic')->label('Profile Picture')->type('image')->prop("accept", ['image/jpeg', 'image/png'])->prop("crop", true)->prop("aspect-ratio", 1 / 1);

return $content();
