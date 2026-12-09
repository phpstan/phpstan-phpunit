<?php declare(strict_types = 1);

namespace PHPStan\Type\PHPUnit;

use PHPStan\Rules\PHPUnit\PHPUnitVersionDetector;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class StubFilesTest extends TypeInferenceTestCase
{

	/** @return mixed[] */
	public static function dataFileAsserts(): iterable
	{
		yield from self::gatherAssertTypes(__DIR__ . '/data/stub-files.php');

		$phpUnitVersion = (new PHPUnitVersionDetector())->createPHPUnitVersion();
		if (!$phpUnitVersion->minVersion(12, 0)->yes()) {
			yield from self::gatherAssertTypes(__DIR__ . '/data/stub-files-before-12.php');
		}

		if (!$phpUnitVersion->minVersion(10, 0)->yes()) {
			return;
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/stub-files-assert-is-list.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	#[DataProvider('dataFileAsserts')]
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
		return [__DIR__ . '/../../../extension.neon'];
	}

}
