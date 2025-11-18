<!DOCTYPE html>
<html>
<body>

<form method="post">
    Enter value to search: 
    <input type="text" name="value">
    <input type="submit" value="Search">
</form>

<?php
// Create array
$numbers = array(5, 12, 8, 25, 30, 17, 2, 90, 45, 11);

// Run ONLY after form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $search = $_POST["value"];
    $found = false;
    $indexFound = -1;

    // Linear search
    for ($i = 0; $i < count($numbers); $i++) {
        if ($numbers[$i] == $search) {
            $found = true;
            $indexFound = $i;
            break;
        }
    }

    // Output result
    if ($found) {
        echo "<p><strong>$search</strong> found at index <strong>$indexFound</strong>.</p>";
    } else {
        echo "<p><strong>$search</strong> not found.</p>";
    }
}
?>

</body>
</html>

