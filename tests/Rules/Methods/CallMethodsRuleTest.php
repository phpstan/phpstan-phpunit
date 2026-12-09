<?php declare(strict_types = 1);

namespace PHPStan\Rules\Methods;

use PHPStan\Rules\PHPUnit\PHPUnitVersionDetector;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<CallMethodsRule>
 */
class CallMethodsRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return self::getContainer()->getByType(CallMethodsRule::class);
	}

	public function testBug222(): void
	{
		$this->analyse([__DIR__ . '/data/bug-222.php'], []);
	}

	public function testStubFiles(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Named arguments require PHP 8.0.');
		}

		$phpUnitVersion = (new PHPUnitVersionDetector())->createPHPUnitVersion();
		$errors = [];
		if ($phpUnitVersion->minVersion(10, 4)->yes()) {
			$errors[] = [
				'Parameter #2 $methods of method PHPUnit\\Framework\\TestCase::createPartialMock() expects list<non-empty-string>, array{\'\'} given.',
				22,
			];
		}
		if ($phpUnitVersion->minVersion(11, 3)->yes()) {
			$errors[] = [
				'Parameter #2 $configuration of method PHPUnit\\Framework\\TestCase::createConfiguredMock() expects array<non-empty-string, mixed>, array{1: \'foo\'} given.',
				23,
			];
		}
		// PHPUnit declares @no-named-arguments on MockBuilder since 9.4, the tests run on 9.5 and newer
		$errors[] = [
			'Method PHPUnit\\Framework\\MockObject\\MockBuilder<StubFilesCallMethods\\Foo>::setMockClassName() invoked with named argument $name, but it\'s not allowed because of @no-named-arguments.',
			24,
		];

		$this->analyse([__DIR__ . '/data/stub-files.php'], $errors);
	}

	/**
	 * @return string[]
	 */
	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
		];
	}

}
