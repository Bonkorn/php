# Weather Report: my answers

## 1. Before the extra rule, the page shows one word for the temperature.
**(a)** Hot, Hot, Warm, Warm, Cool, Cool;
**(b)** `<?php if ($temperature >= 30): ?> <p>Hot</p>`

(a) Which word does the page show for 32, 30, 24, 20, 19 and 12?

(b) Which lines of your code decide the word for 30?


## 2. After the extra rule, the page has a word for low temperatures.
**(a)** Cool, Cool, Freezing, Freezing;
**(b)** `<?php else: ?> <p>Freezing</p>`
**(c)** the value of temperature is checked from highest to lowest, so any value below 0, is "Freezing", so it goes to `else`

(a) Which word does the page show for 5, 0, -1 and -12?

(b) Where in the chain did you put the check for "Freezing"?

(c) Why does the check for "Freezing" go there?


## 3. A classmate wrote the checks in this order.
**(a)** 32, 30 get the word Warm instead of Hot
**(b)** `<?php if ($temperature >= 30): ?> <p>Hot</p> <?php elseif ($temperature >= 20): ?> <p>Warm</p> ...`
```php
<?php if ($temperature >= 20): ?>
  <p>Warm</p>
<?php elseif ($temperature >= 30): ?>
  <p>Hot</p>
<?php else: ?>
  <p>Cool</p>
<?php endif; ?>
```

(a) Which of the temperatures 32, 30, 24, 20, 19 and 12 get the wrong word?

(b) Write the corrected code.


## 4. The club changes the rule for "Hot".
**(a)** old: `<?php if ($temperature >= 30): ?>`, new: `<?php if ($temperature >= 35): ?>`
**(b)** 32, 30 show the word Warm, old line show Hot

- Before: "Hot" is 30 degrees or more.
- After: "Hot" is 35 degrees or more.

(a) Write the old line and the new line of your page.

(b) Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?


## 5. The temperature can be a number with a decimal, for example `29.5`.
**(a)** Warm
**(b)** yes, it is false for `<?php if ($temperature >= 30): ?> <p>Hot</p>`, true for `<?php elseif ($temperature >= 20): ?> <p>Warm</p>`

(a) Which word does your page show for `29.5`?

(b) Is the word right?
