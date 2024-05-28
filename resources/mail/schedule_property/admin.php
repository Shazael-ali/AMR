<p style='line-height:1.2;'>
    You have received a new request to schedule a property evaluation <br>
    the contact is
</p>
<p>Full Name: <?= $data['first_name'] . " " . $data['last_name']; ?></p>
<p>Email: <?= $data['email']; ?></p>
<p>phone: <?= $data['phone']; ?></p>
<p>Type: <?= $data['type']['label']; ?></p>

<p>Property Aaddress: <?= $data['property_address']; ?></p>