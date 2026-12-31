# Rectangle Area: my answers

## 1. Before the extra rule, the page calls the area function with width 6 and height 4.
**(a)** `6`, `4`;
**(b)** `24`;
**(c)** `$area`

(a) What is the value of each parameter during the call?

(b) What value does the function return?

(c) Which variable keeps the returned value?


## 2. After the extra rule, the page also shows the perimeter.
**(a)** 20, 16, 8;
**(b)** `return ($width + $height) * 2;`

(a) Which perimeter does the page show for 6 by 4, 5 by 3 and 0 by 4?

(b) What is the `return` line of your perimeter function?


## 3. A classmate wrote the perimeter function like this. For 6 by 4, it returns `16`, not `20`.
**(a)** calculation follow bodmas rules, it does `2 * $width` (becomes 12) first, then sum `12 and 4` (becomes 16)
**(b)** wrong: `2 * $width + $height`, correct: `2 * ($width + $height)`
```php
function calculate_rectangle_perimeter($width, $height)
{
    return 2 * $width + $height;
}
```

(a) Why does the function return `16`?

(b) Write the wrong line and the corrected line.


## 4. The area of 0 by 4 is 0, but the perimeter is not 0. Why does the 0 change one result to 0 and not the other?
calculate area uses `$width * $height` (0 multiply by 4 becomes 0), calculate perimeter uses `($width + $height) * 2` (it does sum 4, then multiply 4 by 2 becomes 8)

## 5. A classmate wrote the area line in the page as `<p>Area: <?= calculate_rectangle_area(6, 4) ?></p>`. The page shows the right area. What goes wrong if someone changes `$width` to `5`?
even if someone changes the value of `$width` variable that was declared, it will not affect the classmate's area calculation, classmate use a fixed value instead of the variable for the calculation