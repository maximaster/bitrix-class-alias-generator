<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases\Tests;

use Maximaster\BitrixAliases\Command;
use Maximaster\BitrixAliases\HelpRequestedException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class CommandTest extends TestCase
{
    #[Test]
    public function parsesModuleArgument(): void
    {
        $command = (new Command(['cmd', '--module', 'main']))->parse();

        self::assertSame(['main'], $command->getModules());
        self::assertTrue($command->hasModules());
    }

    #[Test]
    public function parsesMultipleModules(): void
    {
        $command = (new Command(['cmd', '--module', 'main', '--module', 'iblock']))->parse();

        self::assertSame(['main', 'iblock'], $command->getModules());
    }

    #[Test]
    public function parsesAliasPathArgument(): void
    {
        $command = (new Command(['cmd', '--alias-path', '/some/path.php']))->parse();

        self::assertSame(['/some/path.php'], $command->getAliasPaths());
        self::assertTrue($command->hasAliasPaths());
    }

    #[Test]
    public function parsesOutputArgument(): void
    {
        $command = (new Command(['cmd', '--output', '/output/dir']))->parse();

        self::assertSame('/output/dir', $command->getOutputPath());
        self::assertTrue($command->hasOutputPath());
    }

    #[Test]
    public function parsesDocumentRootArgument(): void
    {
        $command = (new Command(['cmd', '--document-root', '/var/www']))->parse();

        self::assertSame('/var/www', $command->getDocumentRoot());
    }

    #[Test]
    public function helpThrowsHelpRequestedException(): void
    {
        $this->expectException(HelpRequestedException::class);

        ob_start();
        try {
            (new Command(['cmd', '--help']))->parse();
        } finally {
            ob_end_clean();
        }
    }

    #[Test]
    public function shortHelpThrowsHelpRequestedException(): void
    {
        $this->expectException(HelpRequestedException::class);

        ob_start();
        try {
            (new Command(['cmd', '-h']))->parse();
        } finally {
            ob_end_clean();
        }
    }

    #[Test]
    public function throwsOnUnknownArgument(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unknown argument: --foo');

        (new Command(['cmd', '--foo']))->parse();
    }

    #[Test]
    public function throwsOnMissingOptionValue(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Missing value for --module argument');

        (new Command(['cmd', '--module']))->parse();
    }

    #[Test]
    public function validateThrowsWhenNoSourcesSpecified(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('No source files specified');

        $command = (new Command(['cmd', '--output', '/out']))->parse();
        $command->validate();
    }

    #[Test]
    public function validateThrowsWhenNoOutputSpecified(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Output path is required');

        $command = (new Command(['cmd', '--module', 'main']))->parse();
        $command->validate();
    }

    #[Test]
    public function validatePassesWithModuleAndOutput(): void
    {
        $command = (new Command(['cmd', '--module', 'main', '--output', '/out']))->parse();
        $command->validate();

        self::assertTrue($command->hasModules());
        self::assertTrue($command->hasOutputPath());
    }

    #[Test]
    public function validatePassesWithAliasPathAndOutput(): void
    {
        $command = (new Command(['cmd', '--alias-path', '/file.php', '--output', '/out']))->parse();
        $command->validate();

        self::assertTrue($command->hasAliasPaths());
        self::assertTrue($command->hasOutputPath());
    }

    #[Test]
    public function defaultsHaveNoModulesOrPaths(): void
    {
        $command = new Command(['cmd']);

        self::assertFalse($command->hasModules());
        self::assertFalse($command->hasAliasPaths());
        self::assertFalse($command->hasOutputPath());
        self::assertFalse($command->hasHelp());
        self::assertNull($command->getDocumentRoot());
    }
}
