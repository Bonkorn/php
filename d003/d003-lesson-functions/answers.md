# Functions: my answers

One to three sentences for each answer is enough.

## 1. This page calls `calculate_break_minutes` once.
**(a)** `$minutes`: 10, `$breaks`: 3;
**(b)** Breaks: 30 minutes
```php
<?php

function calculate_break_minutes($minutes, $breaks)
{
    return $minutes * $breaks;
}

$total = calculate_break_minutes(10, 3);
?>
<p>Breaks: <?= $total ?> minutes</p>
```

(a) What are the values of `$minutes` and `$breaks` during the call?

(b) What text does the page show?


## 2. A classmate wrote this function. The page shows `Total: 30 minutes` in place of `Total: 60 minutes`.
**(a)** it sum `$warmupMinutes` twice instead of sum `$warmupMinutes` and `$practiceMinutes`;
**(b)** wrong: `$warmupMinutes + $warmupMinutes`, correct: `$warmupMinutes + $practiceMinutes`
```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $warmupMinutes;
}

$saturdayTotal = calculate_total_minutes(15, 45);
?>
<p>Total: <?= $saturdayTotal ?> minutes</p>
```

(a) Why does the page show 30?

(b) Write the wrong line and the corrected line.


## 3. A classmate wants to calculate the average length of two sessions. The function returns `67.5` for the sessions 40 and 55.
**(a)** no;
**(b)** the calculation follow bodmas rules, it divide `$second` by 2 = (becomes 27.5) first, then sum `$first` and 27.5 (becomes 67.5);
**(c)** wrong: `$first + $second / 2`; correct: put the `()` brackets in `($first + $second) / 2` to do sum first, then divide, to get the expected calculation of 47.5
```php
function calculate_average_minutes($first, $second)
{
    return $first + $second / 2;
}
```

(a) Is `67.5` right?

(b) What does the function calculate?

(c) Write the wrong line and the corrected line.


## 4. This page shows a warning in place of the total, but the function calculates the right value.
**(a)** `$total` is a undefined variable (was not declared and assigned value in the php);
**(b)** move the `calculate_total_minutes(15, 45);` to: fix #1. in the php: `$total = calculate_total_minutes(15, 45);`, fix #2: in the html: `<p>Total: <?= $total = calculate_total_minutes(15, 45); ?> minutes</p>`
```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

calculate_total_minutes(15, 45);
?>
<p>Total: <?= $total ?> minutes</p>
```

(a) Why does the page show a warning?

(b) Write two corrected versions of the code.


## 5. The open hour has 0 minutes of warm-up. The page calls `calculate_total_minutes(0, 50)` and `calculate_minutes_left(0, 50)`.
**(a)** `calculate_total_minutes(0, 50)`: 0 is `$warmupMinutes` and 50 is `$practiceMinutes`, `calculate_minutes_left(0, 50)`: 0 is `$totalMinutes` and 50 is `$usedMinutes`;
**(b)** `calculate_total_minutes(0, 50)`: sum 0 and 50 becomes 50, `calculate_minutes_left(0, 50)`: subtract 50 from 0 becomes -50; the order doesnt matter in sum and multiply operation (e.g `2 + 4 = 6` same as `4 + 2 = 6`, `3 * 5 = 15` same `5 * 3 = 15`), but the order matter in subtract and divide operation: (e.g `6 - 3 = 3` not same as `3 - 6 = -3`, `10 / 2 = 5` not same as `2 / 10 = 0.2`)

(a) What do the two numbers mean in each of the two calls?

(b) Why does `calculate_total_minutes(0, 50)` give a total that makes sense, but `calculate_minutes_left(0, 50)` does not?
