<?php
// Page 19: Section 16 - Conditional Statements (if...elseif...else)
$grade = 88;

if ($grade >= 90) {
    echo "Excellent";
} elseif ($grade >= 85) {
    echo "Very Good";
} elseif ($grade >= 75) {
    echo "Passed";
} else {
    echo "Failed";
}
