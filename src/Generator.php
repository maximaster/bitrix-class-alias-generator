<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use RuntimeException;

final readonly class Generator
{
    private const string FILE_NAME = '/compatibility.php';
    private const string PATTERN = '/registerClassAliases\s*\(\s*\[(.*?)\]\s*\)/s';

    /**
     * @param non-empty-list<non-empty-string> $sourcePaths
     */
    public function generate(array $sourcePaths, string $destinationPath): void
    {
        $aliases = [];
        foreach ($sourcePaths as $sourcePath) {
            $content = file_get_contents($sourcePath);
            if ($content === false) {
                throw new RuntimeException(sprintf('Cannot read compatibility file: %s', $sourcePath));
            }

            $aliases = array_merge($aliases, $this->extractAliases($content));
        }

        $output = $this->generatePhpFile($aliases);

        if (is_dir($destinationPath) === false && mkdir($destinationPath, 0755, true) === false) {
            throw new RuntimeException(sprintf('Cannot create directory: %s', $destinationPath));
        }

        if (file_put_contents($destinationPath . self::FILE_NAME, $output) === false) {
            throw new RuntimeException(sprintf('Cannot write destination file: %s', $destinationPath));
        }
    }

    /**
     * @return non-empty-array<non-empty-string, non-empty-string>
     */
    private function extractAliases(string $content): array
    {
        if (preg_match(self::PATTERN, $content, $matches) === false) {
            throw new RuntimeException('Cannot find registerClassAliases array in source file');
        }

        $arrayContent = $matches[1];
        $phpCode = sprintf('return [%s];', $arrayContent);

        $aliases = eval($phpCode);

        if (is_array($aliases) === false) {
            throw new RuntimeException('Extracted content is not an array');
        }

        if ($aliases === []) {
            throw new RuntimeException('Aliases array is empty');
        }

        $validatedAliases = [];
        foreach ($aliases as $key => $value) {
            if (is_string($key) === false || $key === '' || is_string($value) === false || $value === '') {
                continue;
            }

            $validatedAliases[$key] = $value;
        }

        if ($validatedAliases === []) {
            throw new RuntimeException('Aliases array is empty');
        }

        return $validatedAliases;
    }

    /**
     * @param non-empty-array<non-empty-string, non-empty-string> $aliases
     */
    private function generatePhpFile(array $aliases): string
    {
        $lines = ['<?php', ''];
        foreach ($aliases as $old => $new) {
            $lines[] = sprintf("class_alias('%s', '%s');", $new, $old);
        }

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}
