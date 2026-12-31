# Favourite List: my answers

## 1. Before the extra rules, the page source has lines between `<h1>` and `</main>`.
**(a)** `<ul> <li>Accessible HTML</li> <li>Responsive CSS</li> <li>Small JavaScript interactions</li> </ul>`;
**(b)** `<p>No favourites yet.</p>`


(a) Which lines does the page source show there for the three favourites?

(b) Which lines does the page source show there for `$favourites = [];`?


## 2. After the extra rules: which lines does the page source show between `<h1>` and `</main>` for `$isPublic = false;` and the three favourites?
`<p>This list is private.</p>`

## 3. A classmate checks for an empty list like this.
**(a)** only the heading `Favourite web topics`;
**(b)** `$favourites === ''` checks for existing element with no value, `$favourites = [];` has no element, use `$favourites === ''` to check if it has no element;
**(c)** wrong: `<?php if ($favourites === ''): ?>`, correct: `<?php if ($favourites === []): ?>`
```php
<?php if ($favourites === ''): ?>
  <p>No favourites yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($favourites as $favourite): ?>
      <li><?= $favourite ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
```

(a) What does the page show for `$favourites = [];`?

(b) Why does the page not show "No favourites yet."?

(c) Write the wrong line and the corrected line.


## 4. The array has four favourites.
**(a)** 4;
**(b)** 1;
**(c)** the guard only run once to check if `$favourites` has no element, `forEach` run 4 times because there are 4 values in the array

(a) How many times does your loop run?

(b) How many times does your `if ($favourites === [])` check run?

(c) Why are the two numbers different?
