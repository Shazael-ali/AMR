<?php

use app\lib\cms\Setting;

$setting = new Setting();

$general = $setting->category("general")->label("General");
$general->field("logo")->type("image")->label("Logo")->defaultValue("")->attribute("accept", "images/*");
$general->field("footer_logo")->type("image")->label("Footer Logo")->defaultValue("")->attribute("accept", "images/*");
$general->field("favicon")->type("image")->label("Favicon")->defaultValue("")->attribute("accept", "images/*");
$general->field("address")->type("string")->label("Address")->defaultValue("");
$general->field("map_link")->type("string")->label("Map Link")->defaultValue("");
$general->field("phone")->type("string")->label("Phone")->defaultValue("");

// $general->field("year")->type("string")->label("Year")->defaultValue("1987")->attribute("type", "number")->attribute("min", 0)->attribute("max", 9999);

$social = $setting->category("social")->label("Social Media");
$social->field("facebook")->label("Facebook")->icon("mdiFacebook")->defaultValue("#");
$social->field("twitter")->label("Twitter")->icon("mdiTwitter")->defaultValue("#");
$social->field("instagram")->label("Instagram")->icon("mdiInstagram")->defaultValue("#");
$social->field("linkedin")->label("Linkedin")->icon("mdiLinkedin")->defaultValue("#");
$social->field("tiktok")->label("TikTok")->icon("mdiTiktok")->defaultValue("#");


return $setting();
