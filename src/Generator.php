<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use RuntimeException;

final readonly class Generator
{
    private const string FILE_PATH = '/bitrix/modules/main/include';
    private const string FILE_NAME = '/compatibility.php';
    private const string PATTERN = '/registerClassAliases\s*\(\s*\[(.*?)\]\s*\)/s';

    public function generate(string $documentRoot, string $destinationPath): void
    {
        $sourcePath = $documentRoot . self::FILE_PATH . self::FILE_NAME;
        if (file_exists($sourcePath) === false) {
            throw new RuntimeException(sprintf('Compatibility file not found: %s', $sourcePath));
        }

        $content = file_get_contents($sourcePath);
        if ($content === false) {
            throw new RuntimeException(sprintf('Cannot read compatibility file: %s', $sourcePath));
        }

        $aliases = $this->extractAliases($content);
        $output = $this->generatePhpFile($aliases);

        if (is_dir($destinationPath) === false && mkdir($destinationPath, 0755, true) === false) {
            throw new RuntimeException(sprintf('Cannot create directory: %s', $destinationPath));
        }

        if (file_put_contents($destinationPath . self::FILE_NAME, $output) === false) {
            throw new RuntimeException(sprintf('Cannot write destination file: %s', $destinationPath));
        }
    }

    /**
     * @return array<string, string>
     */
    private function extractAliases(string $content): array
    {
        if (preg_match(self::PATTERN, $content, $matches) === false) {
            throw new RuntimeException('Cannot find registerClassAliases array in source file');
        }

        $arrayContent = $matches[1];
        $phpCode = sprintf('return [%s];', $arrayContent);

        $aliases = eval($phpCode);

        if (!is_array($aliases)) {
            throw new RuntimeException('Extracted content is not an array');
        }

        /** @var array<string, string> $aliases */
        return $aliases;
    }

    /**
     * @param array<string, string> $aliases
     */
    private function generatePhpFile(array $aliases): string
    {
        $lines = ['<?php', ''];
        foreach ($aliases as $old => $new) {
            $lines[] = sprintf('class_alias(\'%s\', \'%s\');', $new, $old);
        }

        $lines[] = '';

        return implode(PHP_EOL, $lines);
    }
}
