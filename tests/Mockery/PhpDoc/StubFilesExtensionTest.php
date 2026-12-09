<?php declare(strict_types = 1);

namespace PHPStan\Mockery\PhpDoc;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;
use function array_map;
use function basename;

class StubFilesExtensionTest extends TestCase
{

	/**
	 * @return iterable<string, array{string|null, list<string>}>
	 */
	public static function dataFilesForVersion(): iterable
	{
		yield 'unknown version' => [null, ['LegacyMockInterface.stub']];
		yield '1.6.12' => ['1.6.12.0', ['LegacyMockInterface.stub']];
		yield '1.6.13' => ['1.6.13.0', ['LegacyMockInterface-1.6.13.stub']];
		yield '1.6.x-dev' => ['1.6.9999999.9999999-dev', ['LegacyMockInterface-1.6.13.stub']];
	}

	/**
	 * @dataProvider dataFilesForVersion
	 * @param list<string> $expectedFiles
	 */
	public function testFilesForVersion(?string $mockeryVersion, array $expectedFiles): void
	{
		$files = StubFilesExtension::getFilesForVersion($mockeryVersion);

		self::assertSame($expectedFiles, array_map(static fn (string $file): string => basename($file), $files));
		foreach ($files as $file) {
			self::assertFileExists($file);
		}
	}

	public function testFilesForInstalledVersion(): void
	{
		self::assertSame(
			StubFilesExtension::getFilesForVersion(InstalledVersions::getVersion('mockery/mockery')),
			(new StubFilesExtension())->getFiles(),
		);
	}

}
