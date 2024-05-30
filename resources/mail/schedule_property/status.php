<?php if ($data['status'] == 'accepted') { ?>
    <p> Dear <?= $data['first_name'] . " " . $data['last_name']; ?>,</p>
    <p>We are pleased to inform you that your request for an AMR assessment has been accepted.</p>
    <p> Our team will be in touch with you soon to discuss the next steps.</p>
    <p> Thank you for your patience and understanding. We look forward to working with you.</p>
    <p> Best regards,</p>
<?php } ?>

<?php if ($data['status'] == 'rejected') { ?>
    <p> Dear <?= $data['first_name'] . " " . $data['last_name']; ?>,
    <p> We regret to inform you that your request for an AMR assessment has been rejected. </p>
    <p> Our team has reviewed your request and unfortunately, it does not meet our criteria.</p>

    <p> If you have any questions or concerns, please don't hesitate to reach out to us.</p>
    <p> Thank you for your understanding.</p>
    <p> Best regards,</p>


<?php } ?>