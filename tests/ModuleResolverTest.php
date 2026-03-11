<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases\Tests;

use Maximaster\BitrixAliases\ModuleResolver;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ModuleResolverTest extends TestCase
{
    #[Test]
    public function resolvesModuleWithIncludeCompatibility(): void
    {
        $tmpDir = sys_get_temp_dir() . '/bitrix-resolver-test-' . uniqid();
        $modulePath = $tmpDir . '/bitrix/modules/main/include';
        mkdir($modulePath, 0755, true);
        file_put_contents($modulePath . '/compatibility.php', '<?php');

        try {
            $resolver = new ModuleResolver($tmpDir);
            $result = $resolver->resolve('main');

            self::assertSame($modulePath . '/compatibility.php', $result);
        } finally {
            @unlink($modulePath . '/compatibility.php');
            @rmdir($modulePath);
            @rmdir($tmpDir . '/bitrix/modules/main');
            @rmdir($tmpDir . '/bitrix/modules');
            @rmdir($tmpDir . '/bitrix');
            @rmdir($tmpDir);
        }
    }

    #[Test]
    public function resolvesModuleWithRootCompatibility(): void
    {
        $tmpDir = sys_get_temp_dir() . '/bitrix-resolver-test-' . uniqid();
        $modulePath = $tmpDir . '/bitrix/modules/main';
        mkdir($modulePath, 0755, true);
        file_put_contents($modulePath . '/compatibility.php', '<?php');

        try {
            $resolver = new ModuleResolver($tmpDir);
            $result = $resolver->resolve('main');

            self::assertSame($modulePath . '/compatibility.php', $result);
        } finally {
            @unlink($modulePath . '/compatibility.php');
            @rmdir($modulePath);
            @rmdir($tmpDir . '/bitrix/modules');
            @rmdir($tmpDir . '/bitrix');
            @rmdir($tmpDir);
        }
    }

    #[Test]
    public function throwsWhenModuleNotFound(): void
    {
        $tmpDir = sys_get_temp_dir() . '/bitrix-resolver-test-' . uniqid();
        mkdir($tmpDir, 0755, true);

        try {
            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage("Module file not found for 'nonexistent'");

            $resolver = new ModuleResolver($tmpDir);
            $resolver->resolve('nonexistent');
        } finally {
            @rmdir($tmpDir);
        }
    }

    #[Test]
    public function prefersIncludeCompatibilityOverRoot(): void
    {
        $tmpDir = sys_get_temp_dir() . '/bitrix-resolver-test-' . uniqid();
        $includePath = $tmpDir . '/bitrix/modules/main/include';
        $rootPath = $tmpDir . '/bitrix/modules/main';
        mkdir($includePath, 0755, true);
        file_put_contents($includePath . '/compatibility.php', '<?php // include');
        file_put_contents($rootPath . '/compatibility.php', '<?php // root');

        try {
            $resolver = new ModuleResolver($tmpDir);
            $result = $resolver->resolve('main');

            self::assertSame($includePath . '/compatibility.php', $result);
        } finally {
            @unlink($includePath . '/compatibility.php');
            @unlink($rootPath . '/compatibility.php');
            @rmdir($includePath);
            @rmdir($rootPath);
            @rmdir($tmpDir . '/bitrix/modules');
            @rmdir($tmpDir . '/bitrix');
            @rmdir($tmpDir);
        }
    }
}
