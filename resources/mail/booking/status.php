<?php date_default_timezone_set('Asia/Dubai'); ?>

<?php if ($data->status == 'reserved') {

    //$new_time = time($data['from'], strtotime('+4 hours')) ;
    $new_from =  date("H:i", strtotime('+4 hours', strtotime($data['from'])));
    $new_to =  date("H:i", strtotime('+4 hours', strtotime($data['to'])));
?>
    <p>Dear <?= $isname; ?>,</p>
    <p>I hope this email finds you well. We appreciate your flexibility and understanding in this matter.</p>
    <p>After reviewing our schedules, we have rescheduled your booking to a new date and time. Please find the updated details below:</p>
    <p>New Date: <?= $data['day'] ?></p>
    <p>New Time: from <?= $new_from ?> to <?= $new_to ?></p>
    <p>Property Address: You can <a href='<?= $propertyurl ?>'> Click here</a> to view the apartment details and access the location. </p>
    <p>We apologize for any inconvenience this may have caused and appreciate your cooperation. We are excited to have you visit us on the new scheduled date and time.</p>
    <p>If you have any questions or concerns, please don't hesitate to reach out to us. We're always here to help.</p>
    <p>Thank you for your understanding, and we look forward to seeing you soon!</p>
    <p>Best regards</p>


<?php } else { ?>
    <p>Dear <?= $isname; ?>,</p>
    <p>We regret to inform you that your booking with us has been canceled. We apologize for any inconvenience this may cause and appreciate your understanding in this matter.
    </p>
    <p>The booking details that have been cancelled are as follows:</p>
    <p>Original Date: <?= $data['day'] ?></p>
    <p>Original Time: from <?= $new_from ?> to <?= $new_to ?></p>
    <p>Property Address: You can <a href='<?= $propertyurl ?>'> Click here</a> to view the apartment details and access the location. </p>
    <p>We apologize for any disruption this may cause to your plans. If you'd like to reschedule or book a new appointment, please let us know and we'll be happy to assist you.
    </p>
    <p>Thank you for your understanding, and we appreciate your business.</p>
    <p>Best regards</p>
<?php } ?>