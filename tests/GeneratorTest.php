<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases\Tests;

use Maximaster\BitrixAliases\Generator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class GeneratorTest extends TestCase
{
    private Generator $generator;

    protected function setUp(): void
    {
        $this->generator = new Generator();
    }

    #[Test]
    public function extractAliasesFromValidContent(): void
    {
        $content = <<<'PHP'
        <?php
        registerClassAliases([
            'OldClass' => 'NewClass',
            'Old\Namespace\Class' => 'New\Namespace\Class',
        ]);
        PHP;

        $aliases = $this->generator->extractAliases($content);

        self::assertSame([
            'OldClass' => 'NewClass',
            'Old\Namespace\Class' => 'New\Namespace\Class',
        ], $aliases);
    }

    #[Test]
    public function extractAliasesThrowsOnNoMatch(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Cannot find registerClassAliases array in source file');

        $this->generator->extractAliases('<?php echo "no aliases here";');
    }

    #[Test]
    public function extractAliasesThrowsOnEmptyArray(): void
    {
        $content = <<<'PHP'
        <?php
        registerClassAliases([]);
        PHP;

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Aliases array is empty');

        $this->generator->extractAliases($content);
    }

    #[Test]
    public function extractAliasesSkipsNonStringEntries(): void
    {
        $content = <<<'PHP'
        <?php
        registerClassAliases([
            'ValidOld' => 'ValidNew',
            0 => 'NumericKey',
            'EmptyValue' => '',
        ]);
        PHP;

        $aliases = $this->generator->extractAliases($content);

        self::assertSame(['ValidOld' => 'ValidNew'], $aliases);
    }

    #[Test]
    public function generatePhpFileProducesCorrectOutput(): void
    {
        $aliases = [
            'OldClass' => 'NewClass',
            'Old\Other' => 'New\Other',
        ];

        $result = $this->generator->generatePhpFile($aliases);

        $expected = "<?php\n\nclass_alias('NewClass', 'OldClass');\nclass_alias('New\\Other', 'Old\\Other');\n";
        self::assertSame($expected, $result);
    }

    #[Test]
    public function generatePhpFileUsesUnixLineEndings(): void
    {
        $aliases = ['Old' => 'New'];
        $result = $this->generator->generatePhpFile($aliases);

        self::assertStringNotContainsString("\r", $result);
        self::assertStringContainsString("\n", $result);
    }

    #[Test]
    public function generateWritesFileToDestination(): void
    {
        $tmpDir = sys_get_temp_dir() . '/bitrix-alias-test-' . uniqid();
        $sourceFile = $tmpDir . '/source.php';

        mkdir($tmpDir, 0755, true);
        file_put_contents($sourceFile, <<<'PHP'
        <?php
        registerClassAliases([
            'OldClass' => 'NewClass',
        ]);
        PHP);

        $outputDir = $tmpDir . '/output';

        try {
            $this->generator->generate([$sourceFile], $outputDir);

            $outputFile = $outputDir . '/compatibility.php';
            self::assertFileExists($outputFile);

            $content = file_get_contents($outputFile);
            self::assertStringContainsString("class_alias('NewClass', 'OldClass');", $content);
        } finally {
            @unlink($sourceFile);
            @unlink($outputDir . '/compatibility.php');
            @rmdir($outputDir);
            @rmdir($tmpDir);
        }
    }
}
