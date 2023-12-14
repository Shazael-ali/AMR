<?php

use app\lib\cms\ContentType;

$content = new ContentType();

$content->linked();
$content->col2()->field('thumbnail')->label('Thumbnail')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$content->col3()->field('featured')->label('Featured')->type('toggle');
$content->local()->field('description')->label('Description')->type('text');
$content->local()->field('date')->label('Date')->type('string');


$schedule = $content->repeater("rpeater");
$content->col3()->field("schedule")->label("Repeater")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $schedule->field("text")->type("text")->label("Text")->defaultValue("")->toArray(),
    ],
    [
        $schedule->field("image")->label("Image")->type("image")->toArray()
    ]

]);

return $content();
