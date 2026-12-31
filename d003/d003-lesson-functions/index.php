<?php

function calculate_places_left($capacity, $signedUp)
{
  return max($capacity - $signedUp, 0);
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Challenge: places left</title>
</head>
<body>
  <h1>Challenge: places left</h1>

  <p><?= calculate_places_left(12, 7) ?></p>
  <p><?= calculate_places_left(12, 12) ?></p>
  <p><?= calculate_places_left(12, 15) ?></p>
</body>
</html>