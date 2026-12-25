<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPUnit\Framework\TestCase;
use function array_merge;
use function array_shift;
use function count;
use function sprintf;

/**
 * @implements Rule<InClassNode>
 */
class ClassCoversExistsRule implements Rule
{

	/**
	 * Covers helper.
	 *
	 */
	private CoversHelper $coversHelper;

	/**
	 * Reflection provider.
	 *
	 */
	private ReflectionProvider $reflectionProvider;

	public function __construct(
		CoversHelper $coversHelper,
		ReflectionProvider $reflectionProvider
	)
	{
		$this->reflectionProvider = $reflectionProvider;
		$this->coversHelper = $coversHelper;
	}

	public function getNodeType(): string
	{
		return InClassNode::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		$classReflection = $node->getClassReflection();

		if (!$classReflection->is(TestCase::class)) {
			return [];
		}

		$classPhpDoc = $classReflection->getResolvedPhpDoc();
		[$classCovers, $classCoversDefaultClasses] = $this->coversHelper->getCoverAnnotations($classPhpDoc);

		if (count($classCoversDefaultClasses) >= 2) {
			return [
				RuleErrorBuilder::message(sprintf(
					'@coversDefaultClass is defined multiple times.',
				))->identifier('phpunit.coversDuplicate')->build(),
			];
		}

		$errors = [];
		$coversDefaultClass = array_shift($classCoversDefaultClasses);

		if ($coversDefaultClass !== null) {
			$className = (string) $coversDefaultClass->value;
			if (!$this->reflectionProvider->hasClass($className)) {
				$errors[] = RuleErrorBuilder::message(sprintf(
					'@coversDefaultClass references an invalid class %s.',
					$className,
				))->identifier('phpunit.coversClass')->build();
			}
		}

		foreach ($classCovers as $covers) {
			$errors = array_merge(
				$errors,
				$this->coversHelper->processCovers($node, $covers, null),
			);
		}

		foreach ($node->getOriginalNode()->attrGroups as $group) {
			foreach ($group->attrs as $attribute) {
				$error = $this->checkCoverageAttribute($attribute, $scope);
				if ($error === null) {
					continue;
				}

				$errors[] = $error;
			}
		}

		return $errors;
	}

	private function checkCoverageAttribute(Node\Attribute $attribute, Scope $scope): ?IdentifierRuleError
	{
		$name = $attribute->name->toLowerString();
		$isMethod = $name === 'phpunit\\framework\\attributes\\coversmethod';
		if (!$isMethod && $name !== 'phpunit\\framework\\attributes\\coversclass') {
			return null;
		}

		$className = $this->getStringArgument($attribute, $scope, 0, 'className');
		if ($className === null) {
			return null;
		}

		$label = $isMethod ? '#[CoversMethod]' : '#[CoversClass]';
		if (!$this->reflectionProvider->hasClass($className)) {
			return RuleErrorBuilder::message(sprintf('%s references an invalid class %s.', $label, $className))
				->identifier('phpunit.coversClass')
				->line($attribute->getStartLine())
				->build();
		}

		$reflection = $this->reflectionProvider->getClass($className);
		if ($reflection->isInterface()) {
			return RuleErrorBuilder::message(sprintf('%s references an interface %s.', $label, $className))
				->identifier('phpunit.coversInterface')
				->line($attribute->getStartLine())
				->build();
		}

		if (!$isMethod) {
			return null;
		}

		$method = $this->getStringArgument($attribute, $scope, 1, 'methodName');
		if ($method === null || $reflection->hasMethod($method)) {
			return null;
		}

		return RuleErrorBuilder::message(sprintf('#[CoversMethod] references an invalid method %s::%s.', $className, $method))
			->identifier('phpunit.coversMethod')
			->line($attribute->getStartLine())
			->build();
	}

	private function getStringArgument(Node\Attribute $attribute, Scope $scope, int $position, string $name): ?string
	{
		foreach ($attribute->args as $index => $arg) {
			if ($arg->name !== null ? $arg->name->toString() !== $name : $index !== $position) {
				continue;
			}

			$strings = $scope->getType($arg->value)->getConstantStrings();
			return count($strings) === 1 ? $strings[0]->getValue() : null;
		}

		return null;
	}

}
