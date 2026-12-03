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
    $binary = match (PHP_OS_FAMILY . ':' . php_uname('m')) {
        'Linux:aarch64' => 'qpdf',
        'Linux:x86_64' => 'qpdf-x86_64',
        'Darwin:arm64' => 'macos-arm64/bin/qpdf',
        'Darwin:x86_64' => 'macos-x86_64/bin/qpdf',
        'Windows:AMD64', 'Windows:x86_64' => 'windows-x86_64/qpdf.exe',
        default => null,
    };
    if ($binary === null) {
        throw new \RuntimeException('Unsupported platform for bundled qpdf');
    }
    $engine = __DIR__ . '/../engine/' . $binary;
    $process = proc_open(
        [$engine, '--warning-exit-0', '--password-file=-', '--decrypt', $path, '-'],
        [['pipe', 'rb'], ['pipe', 'wb'], ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w']],
        $pipes,
        null,
        null,
        ['bypass_shell' => true, 'binary_pipes' => true]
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
