<?php

// Indexed array
$indexedArray = array(225, "Dreams", "Glass", 30, 25, 1, "Globe");

// Associative array
$associativeArray = array(
    '0' => 'Couch',
    'Ice' => 'India',
    '6' => 'Box',
    'Trip' => 'Range'
);

// Print indexed array
echo "<b>Indexed Array:</b><br>";
print_r($indexedArray);
echo "<br><br>";

// Print associative array
echo "<b>Associative Array:</b><br>";
print_r($associativeArray);
echo "<br><br>";

// Combine both arrays
$combinedArray = array_merge($indexedArray, $associativeArray);

echo "<b>Combined Array:</b><br>";
print_r($combinedArray);
echo "<br><br>";

// Get 3rd value from indexed array (index starts from 0)
echo "<b>3rd value from Indexed Array:</b> " . $indexedArray[2] . "<br><br>";

// Get value for key 'Ice' from associative array
echo "<b>Value for key 'Ice':</b> " . $associativeArray['Ice'];

?>
