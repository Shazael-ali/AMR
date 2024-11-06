<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\models\EmailSent;
use app\models\ListingRequest;
use app\models\Newsletter;
use app\models\Request;
use app\models\Subscriber;
use Exception;
use yii\db\Query;
use yii\web\BadRequestHttpException;
use yii\web\HttpException;

class FormController extends Controller
{

    public function beforeAction($action)
    {
        // if ($action->id === 'contact') {
        //     error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
        // }

        // return parent::beforeAction($action);
                try {
                $url = 'https://www.google.com/recaptcha/api/siteverify';
                $data = [
                'secret' => param('captchaSecretKey'),
                'response' => post('formData')['recap'],
                ];
                $options = [
                'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
                ]
                ];
                $context = stream_context_create($options);
                $response = json_decode(file_get_contents($url, false, $context));
                if (!$response || !$response->success) {
                throw new BadRequestHttpException('Invalid captcha');
                }
                return true;
                } catch (BadRequestHttpException $e) {
                error($e->getMessage());
                throw $e;
                } catch (Exception $e) {
                error($e->getMessage(), $e->getTrace());
                throw new HttpException(500, 'Internal Server Error');
                }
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
        $request->type = $data['type']['label'];;
        $request->property_address = $data['property_address'];
        $request->status = 'pending';
        if ($request->save()) {

            $subject = "Request for AMR Assessment";
            $message = mailer()->compose([
                'html' => '@resources/mail/schedule_property/html.php',
            ], ['data' => $data])

                ->setTo([$data['email'] => $data['first_name'] . " " . $data['last_name']])
                ->setFrom([param('sch_senderEmail') => param('sch_senderFromName')])
                ->setSubject($subject);

            $message->send();

            $subjects = "Customer Request for AMR Assessment for a new Apartment";
            $messages = mailer()->compose([
                'html' => '@resources/mail/schedule_property/admin.php',
            ], ['data' => $data])

                ->setFrom([param('sch_senderEmail') => $data['first_name'] . " " . $data['last_name']])
                ->setTo([param('sch_senderEmail') => param('sch_senderFromName')])
                ->setSubject($subjects);

            $messages->send();

            return 'Done';
        } else {
            error('Error while saving the Request 123');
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
        $request->type = $data['type']['label'];
        $request->property_type = $data['propertyType']['label'];
        $request->property_address = $data['property_address'];
        $request->status = 'pending';

        if ($request->save()) {

            $subject = "Property Listing Request Received";
            $message = mailer()->compose([
                'html' => '@resources/mail/list_with_us/html.php',
            ], ['data' => $data])

                ->setTo([$data['email'] => $data['full_name']])
                ->setFrom([param('lwu_senderEmail') => param('lwu_senderFromName')])
                ->setSubject($subject);

            $message->send();

            $subjects = "New Property Listing Request from" . $data['full_name'];
            $messages = mailer()->compose([
                'html' => '@resources/mail/list_with_us/admin.php',
            ], ['data' => $data])

                ->setFrom([param('lwu_senderEmail') => $data['full_name']])
                ->setTo([param('lwu_senderEmail') => param('lwu_senderFromName')])
                ->setSubject($subjects);

            $messages->send();
            return 'Done';
        } else {
            error('Error while saving the Request 321');
        }
    }

    public function actionSubscribe()
    {
        $data = post('data');


        $oldemail = Subscriber::find()->where(['like', 'email', $data['email']])->all();

        if (!$oldemail) {
            $news = new Subscriber();
            $news->email = $data['email'];
            $news->status = 'activated';
            $news->save();
            $uid = \Yii::$app->db->getLastInsertID();

            // $query = (new Query())
            //     ->select(['email_sent.*', 'newsletter.*'])
            //     ->from('email_sent')
            //     ->innerJoin('newsletter', 'email_sent.newsletter_id = newsletter.id')
            //     ->Where(['like', 'newsletter.status', 'activated']);
            // $sunscribe = $query->one();
            $newsub = Newsletter::find()->where(['like', 'status', 'activated'])->one();

            //send newsletter to new user subscriber
            if ($newsub) {
                $subject = $newsub['subject'];
                $message = mailer()->compose([
                    'html' => '@resources/mail/newsletter/email.php',
                ], ['data' => $newsub])

                    ->setTo([$data['email']])
                    ->setFrom([param('sch_senderEmail') => 'AMR Newsletter : ' . $newsub['title']])
                    ->setSubject($subject);
                $message->send();

                // save email sent records
                $sent = new EmailSent;
                $sent->newsletter_id = $newsub['id'];
                $sent->subscriber_id = $uid;
                $sent->title = $subject;
                $sent->email = $data['email'];
                $sent->date_sent = date('Y/m/d');
                $sent->save();
            }

            return 0;
        } else {
            return 1;
        }
    }

    public function actionInterestForm(){

        $data = post('data');
        $offplan = post('offplan');
        $subject = 'AMR | Form Registration OFF Plan';
        $message = mailer()->compose([
        'html' => '@resources/mail/interset-form/html.php',

        ], ['data' => $data,'offplan' => $offplan])
        ->setFrom([$data['email'] => $data['fullName']])
        ->setTo([param('register_senderEmail') => param('register_senderName')])
        ->setSubject($subject);

        $message->send();

        return 'Done';
    }
}
