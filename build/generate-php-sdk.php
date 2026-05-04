<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$nodeApiDir = $root . '/nodejs_sdk/api';
$phpApiDir = $root . '/src/Api';

if (!is_dir($nodeApiDir)) {
    fwrite(STDERR, "Node SDK api directory not found\n");
    exit(1);
}

$files = glob($nodeApiDir . '/*Api.ts');
sort($files);

foreach ($files as $file) {
    $className = basename($file, '.ts');
    if ($className === 'productV202309Api') {
        continue;
    }

    $target = $phpApiDir . '/' . $className . '.php';
    $content = "<?php\n\ndeclare(strict_types=1);\n\nnamespace CamPhanHo\\TiktokShop\\Api;\n\nfinal class {$className} extends VersionedApi\n{\n}\n";
    file_put_contents($target, $content);
}

echo 'Generated ' . count($files) . " API classes\n";
