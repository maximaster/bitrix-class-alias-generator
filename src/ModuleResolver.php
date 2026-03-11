<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use RuntimeException;

final class ModuleResolver
{
    private const string FILE_PATTERN_COMPATIBILITY = '%s/bitrix/modules/%s/include/compatibility.php';
    private const string FILE_PATTERN_CLASSES = '%s/bitrix/modules/%s/compatibility.php';

    /**
     * @var non-empty-list<non-empty-string>
     */
    private static array $filePatterns = [
        self::FILE_PATTERN_COMPATIBILITY,
        self::FILE_PATTERN_CLASSES,
    ];

    public function __construct(
        private readonly string $documentRoot
    ) {
    }

    /**
     * @return non-empty-string
     */
    public function resolve(string $moduleName): string
    {
        $checkedPaths = [];
        foreach (self::$filePatterns as $pattern) {
            $fullPath = sprintf($pattern, $this->documentRoot, $moduleName);
            $checkedPaths[] = $fullPath;

            if ($fullPath === '' || file_exists($fullPath) === false) {
                continue;
            }

            return $fullPath;
        }

        $pathsList = implode(PHP_EOL, array_map(
            static fn (string $path): string => sprintf('  - %s', $path),
            $checkedPaths
        ));

        throw new RuntimeException(
            sprintf(
                "Module file not found for '%s'. Checked paths:\n%s\n\nTry using a different module name or check the file structure.",
                $moduleName,
                $pathsList
            )
        );
    }
}
