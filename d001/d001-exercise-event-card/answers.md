# PHP Event Card: my answers

## 1. Before the extra rules: which lines does the page source show between `<body>` and `</body>`?
`<h1>Community code hour</h1>`, `<p>Topic: Building pages with PHP</p>`, `<p>Length: 30 minutes</p>`

## 2. After the extra rules: which lines does the page source show between `<body>` and `</body>`?
`<h1>Community code hour in Lab 3</h1>`, `<p>Topic: Building pages with PHP</p>`, `<p>Room: Lab 3</p>`, `<p>Length: 30 minutes, with a 10 minute break</p>`

## 3. A classmate typed the heading by hand. The club changes `$eventTitle` to `'Evening code hour'`.
**(a)** tab show `Evening code hour`, heading show `Community code hour`;
**(b)** wrong: `<h1>Community code hour</h1>`, correct: `<h1><?= $eventTitle ?></h1>` so heading also show `Evening code hour`
```php
<title><?= $eventTitle ?></title>
...
<h1>Community code hour</h1>
```

(a) What do the tab and the heading show now?

(b) Write the wrong line and the corrected line.


## 4. A classmate's room line has a mistake.
**(a)** `Parse error: syntax error, unexpected token`;
**(b)** there is no `?` before the `>`, fix: `<?= $room ?>` <- `?` goes here
```php
<p>Room: <?= $room ></p>
```

(a) What does the page show?

(b) Which part of the line is wrong?


## 5. The club wants the tab to show `Community code hour - Saturday coding club`, and the heading must not change.
**php:** `$eventTitle = 'Community code hour`;
**html (new):** `<title><?=$eventTitle?> - Saturday coding club</title>`, `<h1><?=$eventTitle?></h1>`
**(a)** old: `<title><?=$eventTitle?></title>`, new: `<title><?=$eventTitle?> - Saturday coding club</title>`
**(b)** the heading still read `Community code hour` from `<?=$eventTitle?>`, changing tab will not change the heading

(a) Write the old line and the new line.

(b) Why does the heading not change?
