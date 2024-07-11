<?php

use yii\helpers\Url;

return [
    'params' => [
        'menu' => fn () => [
            ['mdiHome', 'Dashboard', Url::to(['/panel/index'], true), route() == "panel/index"],
            ['mdiBookClockOutline', 'Bookings Schedule', Url::to(['/panel/bookings'], true), route() == "panel/bookings"],
            ['mdiFormatListGroupPlus', 'Listing Requests', Url::to(['/panel/listing-requests'], true), route() == "panel/listing-requests"],
            ['mdiCalendarSearch', 'Assessments Requests', Url::to(['/panel/requests'], true), route() == "panel/requests"],
            ['mdiCalendarSearch', 'Type List', Url::to(['/panel/type-list'], true), route() == "panel/type-list"],
            ['mdiAccountPlus', 'Subscribers', Url::to(['/panel/subscriber'], true), route() == "panel/subscriber"],
            ['mdiEmailNewsletter', 'Newsletter', Url::to(['/panel/newsletter'], true), route() == "panel/newsletter"],
            ['mdiEmailFastOutline', 'Email Sent', Url::to(['/panel/email-sent'], true), route() == "panel/email-sent"],

            [
                'title' => ['mdiShapeOutline', 'CMS'],
                'items' => [
                    ...array_map(function ($item) {
                        return [$item['label'], Url::to(['/panel/contents', 'type' => $item['name']], true), route() == "panel/contents" && get("type") == $item['name']];
                    }, param('cms_type')),
                    ['SEO', Url::to(['/panel/seo'], true), route() == "panel/seo"]
                ],
            ],
            [
                'title' => ['mdiAccount', 'Users'],
                'items' => [
                    ['Admins', Url::to(['/panel/admins'], true), route() == "panel/admins"]
                ],
            ],
            ['mdiCog', 'Settings', Url::to(['/panel/settings'], true), route() == "panel/settings"],
        ],
    ],
];
