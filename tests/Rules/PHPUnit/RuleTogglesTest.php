<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use function array_diff;
use function array_values;
use function basename;
use function file_put_contents;
use function get_class;
use function glob;
use function is_dir;
use function lcfirst;
use function mkdir;
use function sha1;
use function sort;
use function sprintf;
use function strlen;
use function strpos;
use function substr;

final class RuleTogglesTest extends PHPStanTestCase
{

	private const RULES_NAMESPACE = 'PHPStan\\Rules\\PHPUnit\\';

	private const RULES_REQUIRING_BLEEDING_EDGE = [
		ClassAttributeRequiresPhpVersionRule::class,
		DataProviderDataRule::class,
		EmptyDataProviderRule::class,
		ShutdownFunctionRule::class,
	];

	private const RULES_REQUIRING_BLEEDING_EDGE_AND_STRICT_RULES = [
		AssertEmptyIsDiscouragedRule::class,
		AssertEqualsIsDiscouragedRule::class,
	];

	private static ?string $configFile = null;

	protected function tearDown(): void
	{
		self::$configFile = null;
	}

	public function testRulesThatDoNotRequireBleedingEdgeAreEnabledByDefault(): void
	{
		self::assertSame(
			self::sorted(array_diff(
				self::allRules(),
				self::RULES_REQUIRING_BLEEDING_EDGE,
				self::RULES_REQUIRING_BLEEDING_EDGE_AND_STRICT_RULES,
			)),
			self::enabledRules([], false, false),
		);
	}

	public function testBleedingEdgeEnablesAdditionalRules(): void
	{
		self::assertSame(
			self::sorted(array_diff(
				self::allRules(),
				self::RULES_REQUIRING_BLEEDING_EDGE_AND_STRICT_RULES,
			)),
			self::enabledRules([], true, false),
		);
	}

	public function testBleedingEdgeWithStrictRulesEnablesEveryRule(): void
	{
		self::assertSame(
			self::allRules(),
			self::enabledRules([], true, true),
		);
	}

	public function testAllRulesCanBeDisabled(): void
	{
		self::assertSame(
			[],
			self::enabledRules(['allRules' => false], true, true),
		);
	}

	/**
	 * @dataProvider provideRules
	 * @param class-string<object> $rule
	 */
	#[DataProvider('provideRules')]
	public function testRuleCanBeEnabledIndividually(string $parameter, string $rule): void
	{
		self::assertSame(
			[$rule],
			self::enabledRules(['allRules' => false, $parameter => true], false, false),
		);
	}

	public function testRuleCanBeDisabledIndividually(): void
	{
		self::assertSame(
			self::sorted(array_diff(self::allRules(), [ClassCoversExistsRule::class])),
			self::enabledRules(['classCoversExists' => false], true, true),
		);
	}

	/**
	 * @return iterable<string, array{string, class-string<object>}>
	 */
	public static function provideRules(): iterable
	{
		foreach (self::allRules() as $rule) {
			$parameter = lcfirst(substr($rule, strlen(self::RULES_NAMESPACE), -strlen('Rule')));

			yield $parameter => [$parameter, $rule];
		}
	}

	/**
	 * @return string[]
	 */
	public static function getAdditionalConfigFiles(): array
	{
		$configFiles = [
			__DIR__ . '/../../../extension.neon',
			__DIR__ . '/../../../rules.neon',
		];

		if (self::$configFile !== null) {
			$configFiles[] = self::$configFile;
		}

		return $configFiles;
	}

	/**
	 * Every rule this extension ships, discovered from the source directory so
	 * that a rule added without a toggle of its own fails the tests above.
	 *
	 * @return list<class-string<object>>
	 */
	private static function allRules(): array
	{
		$files = glob(__DIR__ . '/../../../src/Rules/PHPUnit/*Rule.php');
		self::assertNotFalse($files);

		$rules = [];
		foreach ($files as $file) {
			/** @var class-string<object> $rule */
			$rule = self::RULES_NAMESPACE . basename($file, '.php');
			$rules[] = $rule;
		}

		return self::sorted($rules);
	}

	/**
	 * @param array<string, bool> $phpunitParameters
	 * @return list<class-string<object>>
	 */
	private static function enabledRules(array $phpunitParameters, bool $bleedingEdge, bool $strictRulesInstalled): array
	{
		$config = "parameters:\n";
		$config .= sprintf("\tstrictRulesInstalled: %s\n", self::bool($strictRulesInstalled));
		$config .= sprintf("\tfeatureToggles:\n\t\tbleedingEdge: %s\n", self::bool($bleedingEdge));

		if ($phpunitParameters !== []) {
			$config .= "\tphpunit:\n";
			foreach ($phpunitParameters as $name => $value) {
				$config .= sprintf("\t\t%s: %s\n", $name, self::bool($value));
			}
		}

		$directory = __DIR__ . '/../../tmp';
		if (!is_dir($directory)) {
			mkdir($directory);
		}

		self::$configFile = sprintf('%s/rule-toggles-%s.neon', $directory, sha1($config));
		file_put_contents(self::$configFile, $config);

		$rules = [];
		foreach (self::getContainer()->getServicesByTag('phpstan.rules.rule') as $rule) {
			if (!$rule instanceof Rule) {
				continue;
			}

			$class = get_class($rule);
			if (strpos($class, self::RULES_NAMESPACE) !== 0) {
				continue;
			}

			$rules[] = $class;
		}

		return self::sorted($rules);
	}

	private static function bool(bool $value): string
	{
		return $value ? 'true' : 'false';
	}

	/**
	 * @param array<class-string<object>> $rules
	 * @return list<class-string<object>>
	 */
	private static function sorted(array $rules): array
	{
		$rules = array_values($rules);
		sort($rules);

		return $rules;
	}

}
