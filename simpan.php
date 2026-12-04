
<?php
echo "<h2>Data Form yang Dikirim</h2>";

foreach ($_POST as $key => $value) {
    echo "<p>";

    echo htmlspecialchars($key, ENT_QUOTES, "UTF-8") . ": ";

    if (is_array($value)) {
        echo htmlspecialchars(implode(", ", $value), ENT_QUOTES, "UTF-8");
    } else {
        echo htmlspecialchars($value, ENT_QUOTES, "UTF-8");
    }

    echo "</p>";
}
?>
<a href="form_input.php">Kembali ke Form</a>
