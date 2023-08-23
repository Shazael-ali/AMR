<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;

class FormController extends Controller
{

    public function beforeAction($action)
    {
        if ($action->id === 'form') {
            error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
        }

        return parent::beforeAction($action);
    }
    public function actionForm()
    {
        $data = post('data');
        $subject = 'Lavajet Website message';
        sendEmail(['yahya.a@codendot.com' => 'Yahya Al Omar'], $subject, 'contact-form', ['data' => $data]);
        return 'Done';
    }

    public function actionCareerForm()
    {
        $data = post('data');
        $position = post('position');

        $subject = 'Job Application - ' . $position;
        sendEmail(['yahya.a@codendot.com' => 'Yahya Al Omar'], $subject, 'career-form', ['data' => $data], $data['cv']['path ']);
        return 'Done';
    }
}
