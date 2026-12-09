<?php declare(strict_types = 1);

namespace PHPStan\PhpDoc\PHPUnit;

use PHPStan\Rules\PHPUnit\PHPUnitVersion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function array_map;
use function basename;

class PHPUnitStubFilesExtensionTest extends TestCase
{

	/**
	 * @return iterable<string, array{int|null, int|null, list<string>}>
	 */
	public static function dataFiles(): iterable
	{
		yield 'unknown version' => [null, null, ['TestCase.stub', 'MockBuilder.stub', 'Assert.stub']];
		yield '9.6' => [9, 6, ['TestCase.stub', 'MockBuilder.stub']];
		yield '10.0' => [10, 0, ['TestCase.stub', 'MockBuilder.stub', 'Assert.stub']];
		yield '11.4' => [11, 4, ['TestCase.stub', 'MockBuilder.stub', 'Assert.stub']];
		yield '11.5' => [11, 5, ['TestCase.stub', 'MockBuilder.stub']];
		yield '12.0' => [12, 0, ['MockBuilder.stub']];
		yield '13.1' => [13, 1, ['MockBuilder.stub']];
		yield '13.2' => [13, 2, []];
	}

	/**
	 * @dataProvider dataFiles
	 * @param list<string> $expectedFiles
	 */
	#[DataProvider('dataFiles')]
	public function testFiles(?int $majorVersion, ?int $minorVersion, array $expectedFiles): void
	{
		$extension = new PHPUnitStubFilesExtension(new PHPUnitVersion($majorVersion, $minorVersion));
		$files = $extension->getFiles();

		self::assertSame($expectedFiles, array_map(static fn (string $file): string => basename($file), $files));
		foreach ($files as $file) {
			self::assertFileExists($file);
		}
	}

}
