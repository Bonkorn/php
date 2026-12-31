# PHP inside HTML: my answers

One to three sentences for each answer is enough.

## 1. What HTML does the browser receive for this file? Write the lines that View Page Source shows for the body.
`<h1>Room: Studio 2</h1>`, `<p>12 seats in Studio 2</p>`
```php
<?php

$room = 'Studio 2';
$seats = 12;
?>
<body>
  <h1>Room: <?= $room ?></h1>
  <p><?= $seats ?> seats in <?= $room ?></p>
</body>
```


## 2. A classmate's page shows a warning in place of the room. What is wrong? Which line do you change, and how?
variables are case-sensitive; fix: change both to either `$room` or `$Room`, fix with `$room`: `<?php $room = 'Studio 2'; ?> <p>Room: <?= $room ?></p>`
```php
<?php

$room = 'Studio 2';
?>
<p>Room: <?= $Room ?></p>
```


## 3. A classmate wrote this file. The page shows `Length: 45 minutes minutes`. Why? Change one line so that the page shows `Length: 45 minutes`, and keep the HTML line as it is.
because the paragraph has ` minutes` string and the variable also has ` minutes` string and , `fix: change $durationMinutes = '45 minutes';` to `$durationMinutes = 45;`, also remove `''` so the type of value becomes number
```php
<?php

$durationMinutes = '45 minutes';
?>
<p>Length: <?= $durationMinutes ?> minutes</p>
```


## 4. A classmate double-clicks `index.php` in the file manager. The browser shows the whole file as plain text, from `<?php` to `</html>`, with no heading. Why? What must they do to see the page?
because the `.php` file cannot be viewed with html format if opened directly from the file manager; to view the page with html format, run the following command on console first: `php -S localhost:8000`, then open browser with the URL: `http://localhost:8000`

## 5. This file has a mistake on line 3. Which line does the parse error name? Why does PHP not name line 3?
`<b>Parse error</b>:  syntax error, unexpected variable &quot;$durationMinutes&quot; in <b>\...\index.php</b> on line <b>4</b>`; because `;` was not added after the value of `$topic` to end the statement, fix: `$topic = 'Functions';` <- ; goes here
```php
<?php

$topic = 'Functions'
$durationMinutes = 30;
?>
<p><?= $topic ?></p>
```
