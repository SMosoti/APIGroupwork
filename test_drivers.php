<?php
echo "1. Extension directory: " . ini_get('extension_dir') . "\n\n";

echo "2. PDO Drivers available:\n";
$drivers = PDO::getAvailableDrivers();
print_r($drivers);
echo "\n";

echo "3. PostgreSQL extensions loaded:\n";
$extensions = get_loaded_extensions();
$pgsql_loaded = false;
foreach ($extensions as $ext) {
    if (stripos($ext, 'pgsql') !== false) {
        echo "- $ext: LOADED ✅\n";
        $pgsql_loaded = true;
    }
}
if (!$pgsql_loaded) {
    echo "No PostgreSQL extensions loaded ❌\n";
}

echo "\n4. Full phpinfo link:\n";
echo "   Create a phpinfo.php file with: <?php phpinfo(); ?>\n";
echo "   Then search for 'pdo_pgsql' and 'pgsql' sections\n";