# Temperature Conversion: my answers

## 1. Before the extra rule: write the steps of the calculation for `celsius_to_fahrenheit(20)`, from `$celsius` to the returned value.
1. `20 * 9 = 180`, 2. `180 / 5 = 36`, 3. 36 + 32 = 68

## 2. After the extra rule, the page also converts Fahrenheit to Celsius.
**(a)** 100, 0, 37;
**(b)** `$celsius` already exists before the extra rules, declaring the second `$celsius` will override the values of first `$celsius`

(a) Which Celsius values does the page show for 212, 32 and 98.6 F?

(b) Why does the call that converts Fahrenheit need its own variable `$fahrenheitInput`, and not `$celsius`?


## 3. A classmate wrote the conversion without parentheses: `return $fahrenheit - 32 * 5 / 9;`. For 212 F, the page shows about 194.2, not 100.
**(a)** calculation follow bodmas rules, it does `5 / 9 = 0.555` first, then `32 * 0.555 = 17.777`, then `212 - 17.777 = 194.222`;
**(b)** wrong: `$fahrenheit - 32 * 5 / 9`, correct: `($fahrenheit - 32) * 5 / 9`

(a) Why does the page show about 194.2?

(b) Write the wrong line and the corrected line.


## 4. A classmate wants to show 37 C. They change the call to `celsius_to_fahrenheit(37)`, but the page still shows "0 C equals 98.6 F.".
**(a)** the following variable in the paragraph: `<?= $celsius ?>` assign the value from the variable, `$celsius` uses 0, so it show 0 C;
**(b)** in the php: wrong: `$celsius = 0; $fahrenheit = celsius_to_fahrenheit(37);`, correct: `$celsius = 37; $fahrenheit = celsius_to_fahrenheit($celsius);`

(a) Why does the page show 0 C, not 37 C?

(b) Write the wrong line and the corrected line.


## 5. Why is `-40` C the same as `-40` F? Explain it with the calculation of the contract.
1. `-40 * 9 = -360` (-40 here is the set value of C for calculation), 2. `-360 / 5 = -72`, 3. `-72 + 32 = -40` (-40 here is the returned value for F)