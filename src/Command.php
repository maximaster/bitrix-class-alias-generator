<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use Closure;
use RuntimeException;

final class Command
{
    private const string ARG_MODULE = '--module';
    private const string ARG_ALIAS_PATH = '--alias-path';
    private const string ARG_OUTPUT = '--output';
    private const string ARG_DOCUMENT_ROOT = '--document-root';
    private const string ARG_HELP_SHORT = '-h';
    private const string ARG_HELP_LONG = '--help';

    /**
     * @var list<string>
     */
    private array $modules = [];

    /**
     * @var list<string>
     */
    private array $aliasPaths = [];
    private ?string $outputPath = null;
    private ?string $documentRoot = null;
    private bool $helpRequested = false;

    /**
     * @param list<string> $argv
     */
    public function __construct(
        private readonly array $argv
    ) {
    }

    public function parse(): self
    {
        $args = $this->argv;
        array_shift($args);

        for ($i = 0, $count = count($args); $i < $count;) {
            match ($args[$i]) {
                self::ARG_MODULE => $i = $this->parseOption($args, $i, $this->addModule(...)),
                self::ARG_ALIAS_PATH => $i = $this->parseOption($args, $i, $this->addAliasPath(...)),
                self::ARG_OUTPUT => $i = $this->parseOption($args, $i, $this->setOutputPath(...)),
                self::ARG_DOCUMENT_ROOT => $i = $this->parseOption($args, $i, $this->setDocumentRoot(...)),
                self::ARG_HELP_SHORT, self::ARG_HELP_LONG => $this->showHelp(),
                default => throw new RuntimeException(sprintf('Unknown argument: %s', $args[$i])),
            };
        }

        return $this;
    }

    public function validate(): void
    {
        if (!$this->hasModules() && !$this->hasAliasPaths()) {
            throw new RuntimeException(
                "No source files specified.\n" .
                "Use --module <name> to specify a Bitrix module, or --alias-path <path> to specify a direct file path.\n" .
                "Use --help for more information."
            );
        }

        if (!$this->hasOutputPath()) {
            throw new RuntimeException('Output path is required. Use --output <path> argument.');
        }
    }

    /**
     * @return list<string>
     */
    public function getModules(): array
    {
        return $this->modules;
    }

    /**
     * @return list<string>
     */
    public function getAliasPaths(): array
    {
        return $this->aliasPaths;
    }

    public function getOutputPath(): string
    {
        if ($this->outputPath === null) {
            throw new RuntimeException('Output path is required. Use --output argument');
        }

        return $this->outputPath;
    }

    public function getDocumentRoot(): ?string
    {
        return $this->documentRoot;
    }

    public function hasModules(): bool
    {
        return $this->modules !== [];
    }

    public function hasAliasPaths(): bool
    {
        return $this->aliasPaths !== [];
    }

    public function hasOutputPath(): bool
    {
        return $this->outputPath !== null;
    }

    public function hasHelp(): bool
    {
        return $this->helpRequested;
    }

    /**
     * @param list<string> $args
     * @param Closure(string): void $setter
     */
    private function parseOption(array $args, int $index, Closure $setter): int
    {
        $value = $this->getOptionValue($args, $index);
        $setter($value);

        return $index + 2;
    }

    private function addModule(string $value): void
    {
        $this->modules[] = $value;
    }

    private function addAliasPath(string $value): void
    {
        $this->aliasPaths[] = $value;
    }

    /**
     * @param list<string> $args
     */
    private function getOptionValue(array $args, int $index): string
    {
        $count = count($args);
        if ($index + 1 >= $count) {
            throw new RuntimeException(sprintf('Missing value for %s argument', $args[$index]));
        }

        return $args[$index + 1];
    }

    private function setOutputPath(?string $value): void
    {
        $this->outputPath = $value;
    }

    private function setDocumentRoot(?string $value): void
    {
        $this->documentRoot = $value;
    }

    private function showHelp(): void
    {
        $this->helpRequested = true;
        $this->printHelp();

        throw new HelpRequestedException();
    }

    private function printHelp(): void
    {
        echo <<<HELP
Options:
  --module <name>         Module name to process (can be specified multiple times)
  --alias-path <path>     Path to aliases file (can be specified multiple times)
  --output <path>         Output directory for generated file
  --document-root <path>  Document root path for module resolution (default: current directory)
  --help, -h              Show this help message

HELP;
    }
}
