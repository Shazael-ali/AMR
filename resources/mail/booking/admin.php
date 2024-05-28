You have a new appointment to view this apartment
the client is :
<p>Full Name:<?= $bookuser['name'] ?></p>
<p>Email: <?= $bookuser['email'] ?></p>
<p>phone: <?= $bookuser['phone'] ?></p>
<h2 style='line-height:1.2;'>Message:</h2>
<p style='line-height:1.2;'>
    you have schedule an appointment on :
    date <?= $data['day'] ?> <br>
    <?php
    $new_from =  date("H:i", strtotime('+4 hours', strtotime($data['from'])));
    $new_to =  date("H:i", strtotime('+4 hours', strtotime($data['to'])));
    ?>
    time : from <?= $new_from ?> to <?= $new_to  ?>

    to view this appartemnt <a href='<?= $propertyurl ?>'>Click here</a> <br>
</p>