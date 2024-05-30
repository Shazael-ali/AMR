<p>Dear Admin,</p>
<p>You have received a new property listing request from <?= $data['full_name']; ?> on our website.</p>
<ul>
    <li>Email: <?= $data['email']; ?></li>
    <li>phone: <?= $data['phone']; ?></li>
</ul>

<p>Below are the details of the property:</p>
<ul>
    <li>Type: <?= $data['type']['label']; ?></li>
    <li>Property Type: <?= $data['propertyType']['label']; ?></li>
    <li>Property Address: <?= $data['property_address']; ?></li>


</ul>

<p>Please review the details and contact the customer as needed.</p>
<p>Best regards,</p>