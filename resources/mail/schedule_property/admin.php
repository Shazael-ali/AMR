<p>Dear Admin,</p>
<p>You have received a request from <?= $data['first_name'] . " " . $data['last_name']; ?> to assess their appointment. They have requested an AMR (Automated Media Review) to review their booking.</p>
<p>Customer Details:</p>
<ul>
    <li>Customer Name: <?= $data['first_name'] . " " . $data['last_name']; ?></li>
    <li>Email: <?= $data['email']; ?></li>
    <li>phone: <?= $data['phone']; ?></li>
    <li>Type: <?= $data['type']['label']; ?></li>
    <li>Property Address: <?= $data['property_address']; ?></li>
    <li>Please review the customer's request and take necessary action.</li>
</ul>
<p>Thank you.</p>