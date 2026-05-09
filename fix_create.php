<?php
$f = __DIR__ . '/resources/views/eccd/create.blade.php';
$c = file_get_contents($f);

// Remove the sticky tabs bar div (lines 92-102)
$c = preg_replace(
    '/\n\s*<div style="display: flex; gap: 12px; margin-bottom: 24px;.*?<\/div>\s*\n/s',
    "\n",
    $c,
    1
);

// Remove form-tab CSS rules that are no longer needed
$c = preg_replace('/\.form-tab \{[^}]+\}\s*\n/', '', $c);
$c = preg_replace('/\.form-tab\.active \{[^}]+\}\s*\n/', '', $c);
$c = preg_replace('/\.form-tab:hover[^}]+\}\s*\n/', '', $c);

file_put_contents($f, $c);
echo "create.blade.php cleaned. Size: " . strlen($c) . "\n";
