<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\models\Request;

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

    public function actionListProperty()
    {
        $data = post('data');
        $request = new Request();
        $request->first_name = $data['first_name'];
        $request->last_name = $data['last_name'];
        $request->email = $data['email'];
        $request->phone = $data['phone'];
        $request->type = $data['type'];
        $request->property_address = $data['property_address'];
        $request->status = 'pending';
        if ($request->save()) {
            echo 'Done';
        } else {
            error('Error while saving the Request');
        }
    }
}
