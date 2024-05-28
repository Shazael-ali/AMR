<p style='line-height:1.2;'>
    dear Mr/Mrs <?= $data['first_name'] . " " . $data['last_name']; ?>

</p>
<?php if ($data['status'] == 'accepted') { ?>
    <p style='line-height:1.2;'> We inform you that your request to schedule a property appraisal has been accepted</p>
<?php } ?>
<?php if ($data['status'] == 'rejected') { ?>
    <p style='line-height:1.2;'> Unfortunately, we inform you that your request to schedule a property evaluation has been denied</p>
<?php } ?>
your property is
<p>Type: <?= $data['type']; ?></p>
<p>Property Aaddress: <?= $data['property_address']; ?></p>a