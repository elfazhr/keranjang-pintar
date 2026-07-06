<?php
function fixFile($path) {
    if (!file_exists($path)) return;
    $c = file_get_contents($path);
    if (substr($c, 0, 1) === '"') {
        $decoded = json_decode($c);
        if ($decoded !== null) {
            file_put_contents($path, $decoded);
            echo "Fixed $path\n";
        }
    }
}
fixFile('d:\\Belajar\\Groceries\\reconstruct.php');
fixFile('d:\\Belajar\\Groceries\\restyle_netflix.php');
fixFile('d:\\Belajar\\Groceries\\restyle_gojek.php');
