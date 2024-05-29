    <?php
    $new_from =  date("H:i", strtotime('+4 hours', strtotime($data['from'])));
    $new_to =  date("H:i", strtotime('+4 hours', strtotime($data['to'])));
    ?>
    <p>A new appointment has been scheduled for an apartment viewing. The details are as follows:</p>
    <p>Client Information:</p>
    <ul>
        <li>Full Name: <?= $bookuser['name'] ?></li>
        <li>Email: <?= $bookuser['email'] ?></li>
        <li>Phone: <?= $bookuser['phone'] ?></li>
    </ul>

    <p>Appointment Details:</p>
    <ul>
        <li>Date: <?= $data['day'] ?></li>
        <li>Time:: from <?= $new_from ?> to <?= $new_to  ?></li>
        <li>The view type is : <?= $data['type'] ?></li>
    </ul>