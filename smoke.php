<?php
require __DIR__ . '/src/decrypt.php';
try {
    echo HafzalBZ\PdfPasswordRemover\decryptPdf($argv[1], $argv[2]);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
