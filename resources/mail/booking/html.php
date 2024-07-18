<?php
$new_from =  date("H:i", strtotime('+4 hours', strtotime($data['from'])));
$new_to =  date("H:i", strtotime('+4 hours', strtotime($data['to'])));
?>
<p>Dear <?= $bookuser['name'] ?>,</p>
<p>We are pleased to confirm that you have successfully scheduled an appointment to view our apartment.</p>
<p>Appointment Details:</p>
<ul>
    <li>Date: <?= $data['day'] ?></li>
    <li>Time: from <?= $new_from ?> to <?= $new_to  ?></li>
    <li>The view type is : <?= $data['type'] ?></li>
</ul>

<p>You can <a href='<?= $propertyurl ?>'>Click here</a> to view the apartment details and access the location.</p>
<p>We look forward to showing you around on the scheduled date and time. If you have any questions or need to reschedule, please don't hesitate to contact us at [Your Contact Info].</p>
<p>Thank you for your interest in our apartment, and we'll see you soon!</p>
<p>Best regards,</p>