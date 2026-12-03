<?php
declare(strict_types=1);

namespace HafzalBZ\PdfPasswordRemover;

function decryptPdf(string $file, string $password): string
{
    if (strpbrk($password, "\r\n\0") !== false) {
        throw new \InvalidArgumentException('Invalid password format');
    }
    $path = realpath($file);
    if ($path === false) {
        throw new \RuntimeException('PDF file does not exist');
    }
    $process = proc_open(
        ['qpdf', '--warning-exit-0', '--password-file=-', '--decrypt', $path, '-'],
        [['pipe', 'r'], ['pipe', 'w'], ['file', '/dev/null', 'w']],
        $pipes
    );
    if (!is_resource($process)) {
        throw new \RuntimeException('Unable to start qpdf');
    }
    fwrite($pipes[0], $password . "\n");
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || $output === false) {
        throw new \RuntimeException('Unable to unlock PDF');
    }
    return $output;
}
