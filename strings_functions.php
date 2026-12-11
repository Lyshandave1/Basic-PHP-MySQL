<?php
// Page 18: Section 15 - String Operations (Useful String Functions)
$text = "PHP Programming";

echo strlen($text);
echo "<br>";

echo strtoupper($text);
echo "<br>";

echo strtolower($text);
echo "<br>";

echo str_replace("PHP", "Web", $text);
