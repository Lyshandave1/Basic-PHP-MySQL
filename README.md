# CS328-PROLAN: PHP & MySQL Examples (Pages 1–24)

Lahat ng examples mula **Page 1 hanggang Page 24** ng handout (`CS328-PROLAN: Overview and Basic Syntax of PHP and MySQL`), walang CSS:

| File | Page | Topic / Example | Docker URL |
| --- | --- | --- | --- |
| `welcome.php` | Page 3 | What Is PHP? — `echo "Welcome to PHP Programming!";` | `http://localhost:8080/welcome.php` |
| `student_system.sql` | Pages 5–6 | Example Database (`student_system`) & Example Table (`students` with sample rows) | Auto-imported sa MySQL container |
| `student.php` | Pages 5, 6, 8 | `student.php` — displays `students` table + Student Registration form (`INSERT` + confirmation) | `http://localhost:8080/student.php` |
| `index.php` | — | Directory list of all PHP example files (clickable links, no CSS) | `http://localhost:8080/` |
| `hello_world.php` | Pages 8–9 | Creating a PHP File & Recommended Practice — `echo "Hello World!";` | `http://localhost:8080/hello_world.php` |
| `statements.php` | Page 9 | Section 8: PHP Statements — `Statement 1`, `Statement 2`, `Statement 3` | `http://localhost:8080/statements.php` |
| `variable_name.php` | Page 9 | Section 8: Example — `$name = "Juan"; echo $name;` | `http://localhost:8080/variable_name.php` |
| `comments.php` | Page 10 | Section 9: Comments in PHP (Single-line & Multiline) | `http://localhost:8080/comments.php` |
| `echo_example.php` | Page 11 | Section 10: Displaying Output — Using `echo` | `http://localhost:8080/echo_example.php` |
| `print_example.php` | Page 11 | Section 10: Displaying Output — Using `print` | `http://localhost:8080/print_example.php` |
| `multiple_values.php` | Page 11 | Section 10: Displaying Multiple Values | `http://localhost:8080/multiple_values.php` |
| `concatenation_basic.php` | Page 11 | Section 10: Using String Concatenation | `http://localhost:8080/concatenation_basic.php` |
| `variables.php` | Page 12 | Section 11: Variables, Valid/Invalid Rules, Case Sensitivity | `http://localhost:8080/variables.php` |
| `data_types.php` | Page 13 | Section 12: PHP Data Types (`var_dump`) | `http://localhost:8080/data_types.php` |
| `constant_define.php` | Page 14 | Section 13: Constants — Using `define()` | `http://localhost:8080/constant_define.php` |
| `constant_const.php` | Page 14 | Section 13: Constants — Using `const` | `http://localhost:8080/constant_const.php` |
| `operators_arithmetic.php` | Pages 14–15 | Section 14: Arithmetic Operators | `http://localhost:8080/operators_arithmetic.php` |
| `operators_assignment.php` | Page 15 | Section 14: Assignment Operators | `http://localhost:8080/operators_assignment.php` |
| `operators_comparison.php` | Page 16 | Section 14: Comparison Operators | `http://localhost:8080/operators_comparison.php` |
| `operators_logical.php` | Pages 16–17 | Section 14: Logical Operators | `http://localhost:8080/operators_logical.php` |
| `strings_creating.php` | Page 17 | Section 15: String Operations — Creating Strings | `http://localhost:8080/strings_creating.php` |
| `strings_concatenation.php` | Page 17 | Section 15: String Operations — Concatenation | `http://localhost:8080/strings_concatenation.php` |
| `strings_interpolation.php` | Page 17 | Section 15: String Operations — String Interpolation | `http://localhost:8080/strings_interpolation.php` |
| `strings_functions.php` | Page 18 | Section 15: Useful String Functions (`strlen`, `strtoupper`, `strtolower`, `str_replace`) | `http://localhost:8080/strings_functions.php` |
| `condition_if.php` | Page 18 | Section 16: Conditional Statements — `if` | `http://localhost:8080/condition_if.php` |
| `condition_if_else.php` | Page 19 | Section 16: Conditional Statements — `if...else` | `http://localhost:8080/condition_if_else.php` |
| `condition_if_elseif_else.php` | Page 19 | Section 16: Conditional Statements — `if...elseif...else` | `http://localhost:8080/condition_if_elseif_else.php` |
| `condition_switch.php` | Pages 19–20 | Section 16: Conditional Statements — `switch` | `http://localhost:8080/condition_switch.php` |
| `loop_for.php` | Page 20 | Section 17: Loops — `for` Loop | `http://localhost:8080/loop_for.php` |
| `loop_while.php` | Pages 20–21 | Section 17: Loops — `while` Loop | `http://localhost:8080/loop_while.php` |
| `loop_do_while.php` | Page 21 | Section 17: Loops — `do...while` Loop | `http://localhost:8080/loop_do_while.php` |
| `loop_foreach.php` | Page 21 | Section 17: Loops — `foreach` Loop | `http://localhost:8080/loop_foreach.php` |
| `array_indexed.php` | Page 22 | Section 18: Arrays — Indexed Array | `http://localhost:8080/array_indexed.php` |
| `array_associative.php` | Page 22 | Section 18: Arrays — Associative Array | `http://localhost:8080/array_associative.php` |
| `array_multidimensional.php` | Pages 22–23 | Section 18: Arrays — Multidimensional Array | `http://localhost:8080/array_multidimensional.php` |
| `function_basic.php` | Page 23 | Section 19: Functions — Basic Function | `http://localhost:8080/function_basic.php` |
| `function_parameters.php` | Pages 23–24 | Section 19: Functions — Function with Parameters | `http://localhost:8080/function_parameters.php` |

## Paano i-run gamit ang Docker

1. I-start ang PHP + Apache, MySQL, at phpMyAdmin:
   ```powershell
   docker compose up -d --build
   ```
2. Buksan sa browser:
   - **PHP Examples:** `http://localhost:8080/student.php` (at iba pang `.php` files sa table sa itaas)
   - **phpMyAdmin:** `http://localhost:8081` (auto-logged in bilang `root` / `rootpassword`)
3. Para i-stop:
   ```powershell
   docker compose down
   ```
