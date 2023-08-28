<?php

use app\enums\ContentStatus;
use app\lib\cms\ContentType;
use app\models\Content;

$content = new ContentType();

$content->linked();
$content->local()->field('price')->label('Price')->type('string');
$content->local()->field('description')->label('Description')->type('text');
$content->local()->field('address')->label('Address')->type('string');
$content->local()->field('area')->label('Area')->type('string');
$content->local()->field('price')->label('Price')->type('string');

$content->col1()->field('agent')->label('Agent')->type('select')->prop("options", fn () => array_map(function ($agent) {
    return [
        'value' => $agent->id,
        'label' => $agent->local->title,
    ];
}, Content::find()->where(['type' => 'agents', 'status' => ContentStatus::ACTIVE->value])->all()));
$content->col1()->field('thumbnail')->label('Thumbnail')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$content->col2()->field('video')->label('Video')->type('file')->prop("accept",  ['video/mp4', 'video/webm']);
$content->col2()->field('gallery')->label('Gallery')->type('gallery')->prop("accept",  ['image/jpeg', 'image/png']);
$content->col3()->field('map_link')->label('Map Link')->type('string');
$content->col3()->field('apartement_id')->label('ID')->type('string');
$content->col3()->field('bedrooms')->label('Bedrooms')->type('string');
$content->col3()->field('bathrooms')->label('Bathrooms')->type('string');
$content->col3()->field('parking')->label('Parking')->type('string');
return $content();
