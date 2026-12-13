<?php declare(strict_types = 1);

namespace PHPStan\Rules\Methods;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Runner\Version;
use function version_compare;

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
		$errors = [];
		if (version_compare(Version::id(), '13.0.0', '>=')) {
			// PHPUnit 13 moved with() from InvocationStubber to InvocationMocker, which only expects() returns
			$errors[] = [
				'Call to an undefined method PHPUnit\\Framework\\MockObject\\InvocationStubber::with().',
				21,
			];
		}

		$this->analyse([__DIR__ . '/data/bug-222.php'], $errors);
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
