<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use function count;
use function sprintf;

/**
 * @implements Rule<CallLike>
 */
class AssertSameWithCountRule implements Rule
{

	public function getNodeType(): string
	{
		return CallLike::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if (!$node instanceof Node\Expr\MethodCall && ! $node instanceof Node\Expr\StaticCall) {
			return [];
		}
		if ($node->isPartialFunctionApplication()) {
			return [];
		}
		if (count($node->getArgs()) < 2) {
			return [];
		}
		if (!$node->name instanceof Node\Identifier	|| $node->name->toLowerString() !== 'assertsame') {
			return [];
		}

		if (!AssertRuleHelper::isMethodOrStaticCallOnAssert($node, $scope)) {
			return [];
		}

		$countCall = AssertCountHelper::describeCountCall($node->getArgs()[1]->value, $scope);
		if ($countCall === null) {
			return [];
		}

		return [
			RuleErrorBuilder::message(sprintf('You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, %s).', $countCall))
				->identifier('phpunit.assertCount')
				->fixNode($node, static fn (CallLike $node) => AssertCountHelper::rewriteToAssertCount($node, $scope))
				->build(),
		];
	}

}
