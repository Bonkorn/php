# Conditions and loops: my answers

One to three sentences for each answer is enough.

## 1. This code chooses a message from `$placesLeft`.
**(a)** both show `<p>Only a few places left.</p>`;
**(b)** `$placesLeft = 0` show the wrong result;
**(c)** check `$placesLeft === 0` first, corrected code: `<?php if ($placesLeft === 0): ?> <p>This meeting is full.</p> <?php elseif ($placesLeft <= 3): ?> <p>Only a few places left.</p> ...`
```php
<?php if ($placesLeft <= 3): ?>
  <p>Only a few places left.</p>
<?php elseif ($placesLeft === 0): ?>
  <p>This meeting is full.</p>
<?php else: ?>
  <p><?= $placesLeft ?> places left.</p>
<?php endif; ?>
```

(a) What does the code show for `$placesLeft = 3`, and for `$placesLeft = 0`?

(b) Which result or results are wrong?

(c) Write the corrected code.


## 2. The club changes the rule for "Only a few places left." on the lesson's page.
**(a)** old: `<?php elseif ($placesLeft <= 3): ?>`, new: `<?php elseif ($placesLeft <= 5): ?>`;
**(b)** 4, 5

- Before: 1 to 3 places left.
- After: 1 to 5 places left.

(a) Write the old line and the new line of the lesson's page.

(b) Which values of `$placesLeft` now show a different message?


## 3. A classmate put the heading inside the loop.
**(a)** `<h2>Programme</h2> <li>Quiz</li> <h2>Programme</h2> <li>Talk</li> <h2>Programme</h2> <li>Pair programming</li>`;
**(b)** move `<h2>Programme</h2>` above `<ul>`

```php
<?php
$sessions = ['Quiz', 'Talk', 'Pair programming'];
?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <h2>Programme</h2>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```

(a) Which lines does the page source show between `<ul>` and `</ul>`?

(b) Where must the heading go?


## 4. A classmate's page shows "The programme is not ready yet." for `$sessions = [];`, and the page source has an empty `<ul>`.
**(a)** `<ul>` is already created before `<?php foreach ($sessions as $session): ?>`, so the `<ul>` exists even if `$sessions` is empty
**(b)** `<?php if ($sessions === []): ?> <p>The programme is not ready yet.</p> <?php else: ?> <ul> <?php foreach ($sessions as $session): ?> <li><?= $session ?></li> <?php endforeach; ?> </ul> <?php endif; ?>`

```php
<?php if ($sessions === []): ?>
  <p>The programme is not ready yet.</p>
<?php endif; ?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>


```

(a) What is wrong in the classmate's code?

(b) Write the corrected code.


## 5. Why does `$sessions === []` give `false` for `$sessions = ['Quiz'];`, but `$placesLeft === 0` give `true` for `$placesLeft = 0`? Explain it with what each comparison checks.
`$sessions === []` give `false` for `$sessions = ['Quiz'];` because one is empty, one has something; `$placesLeft === 0` give `true` for `$placesLeft = 0` because despite strict equality, both are the same type (number) and same value (0)