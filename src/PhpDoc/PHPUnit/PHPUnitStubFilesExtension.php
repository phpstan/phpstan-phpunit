<?php declare(strict_types = 1);

namespace PHPStan\PhpDoc\PHPUnit;

use PHPStan\PhpDoc\StubFilesExtension;
use PHPStan\Rules\PHPUnit\PHPUnitVersion;

/**
 * Loads the stubs that the installed PHPUnit version needs.
 * When the version cannot be detected, all of them are loaded.
 */
class PHPUnitStubFilesExtension implements StubFilesExtension
{

	private PHPUnitVersion $phpUnitVersion;

	public function __construct(PHPUnitVersion $phpUnitVersion)
	{
		$this->phpUnitVersion = $phpUnitVersion;
	}

	public function getFiles(): array
	{
		$stubsDirectory = __DIR__ . '/../../../stubs';
		$files = [];

		// the MockBuilder constructor binds the mocked type since PHPUnit 13.2
		if (!$this->phpUnitVersion->minVersion(13, 2)->yes()) {
			if ($this->phpUnitVersion->minVersion(10, 0)->yes()) {
				// TestCase-10.0.stub also declares TestCase for MockBuilder-10.0.stub, getMockFromWsdl() no longer exists since PHPUnit 12.0
				$files[] = $stubsDirectory . '/TestCase-10.0.stub';
				$files[] = $stubsDirectory . '/MockBuilder-10.0.stub';
			} else {
				// the test double factories of TestCase and MockBuilder have generic PHPDocs since PHPUnit 8.2,
				// but the version of PHPUnit 9 and older is not detected
				$files[] = $stubsDirectory . '/TestCase.stub';
				$files[] = $stubsDirectory . '/MockBuilder.stub';
			}
		}

		// assertIsList() exists since PHPUnit 10.0 and asserts the list type itself since PHPUnit 11.4.4
		if (!$this->phpUnitVersion->minVersion(10, 0)->no() && !$this->phpUnitVersion->minVersion(11, 5)->yes()) {
			$files[] = $stubsDirectory . '/Assert.stub';
			$files[] = $stubsDirectory . '/AssertionFailedError.stub';
			$files[] = $stubsDirectory . '/ExpectationFailedException.stub';
		}

		return $files;
	}

}
