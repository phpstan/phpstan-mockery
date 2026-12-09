<?php declare(strict_types = 1);

namespace PHPStan\Mockery;

use Composer\InstalledVersions;
use PHPStan\Testing\TypeInferenceTestCase;
use function version_compare;

class StubFilesTest extends TypeInferenceTestCase
{

	/** @return mixed[] */
	public static function dataFileAsserts(): iterable
	{
		$mockeryVersion = InstalledVersions::getVersion('mockery/mockery');
		if ($mockeryVersion !== null && version_compare($mockeryVersion, '1.6.13', '>=')) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stub-files/mockery-1.6.13.php');
		} else {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stub-files/mockery-1.6.12.php');
		}
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [__DIR__ . '/../../extension.neon'];
	}

}
