<?php declare(strict_types = 1);

namespace PHPStan\PhpDoc\PHPUnit;

use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\PHPUnit\PHPUnitVersionDetector;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\TestCase;

class StubPhpDocTest extends PHPStanTestCase
{

	public function testDeprecatedDescriptionsAreKept(): void
	{
		$phpUnitVersion = (new PHPUnitVersionDetector())->createPHPUnitVersion();
		if (!$phpUnitVersion->minVersion(10, 1)->yes() || $phpUnitVersion->minVersion(12, 0)->yes()) {
			self::markTestSkipped('getMockForTrait() and getMockFromWsdl() are deprecated with a reason from PHPUnit 10.1 until their removal in PHPUnit 12.0.');
		}

		$reflectionProvider = self::getContainer()->getByType(ReflectionProvider::class);

		$getMockForTrait = $reflectionProvider->getClass(MockBuilder::class)->getNativeMethod('getMockForTrait');
		self::assertTrue($getMockForTrait->isDeprecated()->yes());
		self::assertSame('https://github.com/sebastianbergmann/phpunit/issues/5306', $getMockForTrait->getDeprecatedDescription());

		$getMockFromWsdl = $reflectionProvider->getClass(TestCase::class)->getNativeMethod('getMockFromWsdl');
		self::assertTrue($getMockFromWsdl->isDeprecated()->yes());
		self::assertSame('https://github.com/sebastianbergmann/phpunit/issues/5242', $getMockFromWsdl->getDeprecatedDescription());
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [__DIR__ . '/../../../extension.neon'];
	}

}
