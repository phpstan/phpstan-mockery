<?php declare(strict_types = 1);

namespace PHPStan\Mockery\PhpDoc;

use Composer\InstalledVersions;
use OutOfBoundsException;
use PHPStan\PhpDoc\StubFilesExtension as BaseStubFilesExtension;
use function class_exists;
use function version_compare;

class StubFilesExtension implements BaseStubFilesExtension
{

	public function getFiles(): array
	{
		return self::getFilesForVersion(self::getInstalledVersion());
	}

	/**
	 * @return list<string>
	 */
	public static function getFilesForVersion(?string $mockeryVersion): array
	{
		$stubsDirectory = __DIR__ . '/../../../stubs';

		// Mockery declares the return types of shouldReceive(), shouldHaveReceived() and the other methods since 1.6.13
		if ($mockeryVersion !== null && version_compare($mockeryVersion, '1.6.13', '>=')) {
			return [$stubsDirectory . '/LegacyMockInterface-1.6.13.stub'];
		}

		return [$stubsDirectory . '/LegacyMockInterface.stub'];
	}

	private static function getInstalledVersion(): ?string
	{
		if (!class_exists(InstalledVersions::class)) {
			return null;
		}

		try {
			return InstalledVersions::getVersion('mockery/mockery');
		} catch (OutOfBoundsException $e) {
			return null;
		}
	}

}
