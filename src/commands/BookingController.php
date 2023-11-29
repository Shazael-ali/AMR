<?php

namespace app\commands;

use app\models\Booking;
use yii\console\Controller;
use yii\helpers\Console;

class BookingController extends Controller
{
    public function actionGenerateSchedule()
    {
        //Delete not used old bookings


        //create new schedule
        $currentYear = date('Y');
        $currentMonth = date('m');
        $numberOfDays = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $startHour = 10;
        $endHour = 20;
        $daysList = [];
        $timesList = [];
        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            $timeFormatted = sprintf('%02d:00', $hour);
            $timesList[] = $timeFormatted;
        }
        for ($day = 1; $day <= $numberOfDays; $day++) {
            $dayFormatted = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $day);
            $daysList[] = $dayFormatted;
        }

        foreach ($daysList as $day) {
            for ($i = 0; $i < count($timesList) - 1; $i++) {
                $booking = new Booking();
                $booking->day = $day;
                $booking->from = $timesList[$i];
                $booking->to = $timesList[$i + 1];
                $booking->status = 'available';
                if (!$booking->save()) {
                    echo Console::ansiFormat("Error while saving booking" . $day . ':' . $timesList[$i] . '------>' . $timesList[$i + 1], [Console::FG_RED]) . "\n";
                }
            }
        }
        echo Console::ansiFormat("Schedule Generated Successfully", [Console::FG_GREEN]);
    }
}
