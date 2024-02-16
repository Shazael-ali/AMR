<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\models\ListingRequest;
use app\models\Request;

class FormController extends Controller
{

    public function beforeAction($action)
    {
        if ($action->id === 'contact') {
            error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
        }

        return parent::beforeAction($action);
    }
    public function actionContact()
    {
        $data = post('data');
        $subject = post('subject');
        sendEmail([param('receiverEmail') => param('receiverName')], $subject, 'contact-form', ['data' => $data]);
        return 'Done';
    }

    public function actionCareer()
    {
        $data = post('data');
        $subject = 'AMR | Job Application';
        $message = mailer()->compose([
            'html' => '@resources/mail/career-form/html.php',
        ], ['data' => $data])

            ->setTo([param('receiverEmail') => param('receiverName')])
            ->setFrom([param('senderEmail') => $data['fullName']])
            ->setSubject($subject);
        $cv = alias($data['cv']['path']);
        $cv_name = alias($data['cv']['name']);
        $mime = \mime_content_type($cv);
        $message->attach($cv, ['fileName' => $cv_name,   'contentType' => $mime]);
        $message->send();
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

    public function actionListWithUs()
    {
        $data = post('data');

        $fullName = explode(' ', $data['full_name']);

        $request = new ListingRequest();
        $request->first_name = $fullName[0] ?? ''; // First name
        if (sizeof($fullName) > 1) {
            $lastName = '';
            for ($i = 1; $i < sizeof($fullName); $i++) {
                $lastName = $lastName . $fullName[$i] . ' ';
            }
            $request->last_name = $lastName;
        }
        $request->email = $data['email'];
        $request->phone = $data['phone'];
        $request->type = $data['type'];
        $request->property_type = $data['propertyType']['label'];
        $request->property_address = $data['property_address'];
        $request->status = 'pending';

        if ($request->save()) {
            echo 'Done';
        } else {
            error('Error while saving the Request');
        }
    }
}
