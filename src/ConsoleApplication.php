<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use RuntimeException;

final class ConsoleApplication
{
    /**
     * @param list<string> $argv
     */
    public function run(array $argv): int
    {
        try {
            $command = (new Command($argv))->parse();

            if ($command->hasHelp()) {
                return 0;
            }

            $command->validate();
            $sourceFiles = $this->resolveSourceFiles($command);

            $generator = new Generator();
            $generator->generate($sourceFiles, $command->getOutputPath());

            echo sprintf('Success: Aliases generated at %s', $command->getOutputPath()) . PHP_EOL;

            return 0;
        } catch (HelpRequestedException) {
            return 0;
        } catch (RuntimeException $e) {
            echo 'Error: ' . $e->getMessage() . PHP_EOL;
            return 1;
        }
    }

    /**
     * @return non-empty-list<non-empty-string>
     */
    private function resolveSourceFiles(Command $command): array
    {
        $files = array_merge($this->resolveModuleFiles($command), $this->resolveAliasFiles($command));

        if ($files === []) {
            throw new RuntimeException('No source files found');
        }

        return $files;
    }

    /**
     * @return list<non-empty-string>
     */
    private function resolveModuleFiles(Command $command): array
    {
        if ($command->hasModules() === false) {
            return [];
        }

        $documentRoot = $command->getDocumentRoot() ?? getcwd();

        if ($documentRoot === false || $documentRoot === '') {
            throw new RuntimeException('Cannot determine current working directory');
        }

        $resolver = new ModuleResolver($documentRoot);
        $files = [];

        foreach ($command->getModules() as $moduleName) {
            if ($moduleName !== '') {
                $files[] = $resolver->resolve($moduleName);
            }
        }

        return $files;
    }

    /**
     * @return list<non-empty-string>
     */
    private function resolveAliasFiles(Command $command): array
    {
        $files = [];

        foreach ($command->getAliasPaths() as $aliasPath) {
            if ($aliasPath === '') {
                continue;
            }

            if (file_exists($aliasPath) === false) {
                throw new RuntimeException(sprintf('Alias file not found: %s', $aliasPath));
            }

            $files[] = $aliasPath;
        }

        return $files;
    }
}
