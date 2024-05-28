<?php date_default_timezone_set('Asia/Dubai'); ?>
<p style='line-height:1.2;'>
    dear Mr/Mrs <?= $isname; ?>
    <?php if ($data->status == 'reserved') {

    ?>
</p>
<p style='line-height:1.2;'> We inform you that your request to visit one of our apartments has been rescheduled </p>


<p style='line-height:1.2;'>
    To check the appartemnt please <a href='<?= $propertyurl ?>'>Click here</a> </p>
<p style='line-height:1.2;'>
    The new schedule is</p>
date:<?= $data['day'] ?> <br>
<?php //$new_time = time($data['from'], strtotime('+4 hours')) ;
        $new_from =  date("H:i", strtotime('+4 hours', strtotime($data['from'])));
        $new_to =  date("H:i", strtotime('+4 hours', strtotime($data['to'])));
?>
time: from <?= $new_from ?> to <?= $new_to ?>
<?php } else { ?>
    <p style='line-height:1.2;'> Unfortunately, we inform you that your request to visit one of our apartments has been rejected </p>
    <p style='line-height:1.2;'> Our team will contact you as soon as possible </p>

<?php } ?>