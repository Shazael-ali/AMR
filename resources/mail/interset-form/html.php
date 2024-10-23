
<p>Property ID:   <?=$offplan['id'] ?></p>
<p>Property URL:  <?=$offplan['url']?></p>
<p>Listing Type: <?=$offplan['attrs']['listingType']?></p>
<p>Property Name: <?=$offplan['local']['title']?></p>
<p>Property Type: <?=$offplan['attrs']['propertyType']?></p>
<p>Property Price: <?=$offplan['attrs']['price']?></p>
<p>Agent Name:  <?=$offplan['attrs']['agentName']?></p>
<p>Handover Time: <?=$offplan['attrs']['handoverTime']?></p>
<p>Location:  <?=$offplan['attrs']['location']?></p>
<p>Property Plot Size: <?=$offplan['attrs']['plotsize']?></p>
<p>Location Size: <?=$offplan['attrs']['size']?></p>

<p class="fw-bolder">
    <h3>Client Details</h3>
</p>
<p>Full Name: <?= $data['fullName']; ?></p>
<p>Email: <?= $data['email']; ?></p>
<p>Phone Number: <?= $data['phoneNumber']; ?></p>
