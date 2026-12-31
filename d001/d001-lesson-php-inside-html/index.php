<?php
$pageTitle = 'Challenge: the contact link';
$contactEmail = 'saturday@example.com';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?=$pageTitle?></title>
  </head>
  <body>
    <h1><?=$pageTitle?></h1>
    <p>Contact: <a href="mailto:<?=$contactEmail?>"><?=$contactEmail?></a></p>
  </body>
</html>