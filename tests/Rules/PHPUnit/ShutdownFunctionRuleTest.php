<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPStan\Type\FileTypeMapper;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<ShutdownFunctionRule>
 */
final class ShutdownFunctionRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new ShutdownFunctionRule(
			new TestMethodsHelper(
				self::getContainer()->getByType(FileTypeMapper::class),
				new PHPUnitVersion(10, 0),
			),
			$this->createReflectionProvider(),
		);
	}

	public function testRule(): void
	{
		$message = 'Calling register_shutdown_function() in a non-isolated test leaves a callback registered until process shutdown.';
		$this->analyse([__DIR__ . '/data/shutdown-function.php'], [
			[$message, 15],
			[$message, 21],
			[$message, 129],
		]);
	}

	public function testFirstClassCallable(): void
	{
		if (PHP_VERSION_ID < 80100) {
			self::markTestSkipped('First-class callable syntax requires PHP 8.1.');
		}

		$this->analyse([__DIR__ . '/data/shutdown-function-first-class-callable.php'], []);
	}

}
