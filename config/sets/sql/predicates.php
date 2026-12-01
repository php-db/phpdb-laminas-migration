<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagInPredicateRector;
use PhpDb\LaminasMigration\Rector\FlagNullComparisonRector;
use PhpDb\LaminasMigration\Rector\FlagTypedParameterRector;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\Rector\WrapSelectValueRector;
use PhpDb\LaminasMigration\ValueObject\FlagClassConstFetch;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagNew;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\ClassConstFetch\RenameClassConstFetchRector;
use Rector\Renaming\ValueObject\RenameClassAndConstFetch;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassConstFetchRector::class, [
        new RenameClassAndConstFetch('Laminas\Db\Sql\Select', 'JOIN_OUTER_LEFT', 'PhpDb\Sql\Select', 'JOIN_LEFT_OUTER'),
        new RenameClassAndConstFetch(
            'Laminas\Db\Sql\Select',
            'JOIN_OUTER_RIGHT',
            'PhpDb\Sql\Select',
            'JOIN_RIGHT_OUTER',
        ),
        new RenameClassAndConstFetch('PhpDb\Sql\Select', 'JOIN_OUTER_LEFT', 'PhpDb\Sql\Select', 'JOIN_LEFT_OUTER'),
        new RenameClassAndConstFetch('PhpDb\Sql\Select', 'JOIN_OUTER_RIGHT', 'PhpDb\Sql\Select', 'JOIN_RIGHT_OUTER'),
    ]);

    $comparisonTypes =
        'The type arguments are removed. Wrap an identifier in Argument\Identifier'
        . ' or a value in Argument\Value instead.';
    $expressionTypes =
        'Expression types are removed. Wrap each parameter in Argument\Identifier, Argument\Value,'
        . ' Argument\Literal or Argument\Select instead.';
    $operatorTypes = 'Operator types are removed. Pass Argument\Identifier or Argument\Value operands instead.';
    $typeConstants = 'The TYPE_* constants are removed. Use the matching Argument class instead.';

    $flags = [];
    foreach (['Laminas\Db', 'PhpDb'] as $namespace) {
        foreach ([
            'equalTo',
            'notEqualTo',
            'lessThan',
            'greaterThan',
            'lessThanOrEqualTo',
            'greaterThanOrEqualTo',
        ] as $method) {
            $flags[] = new FlagMethodCall(
                "{$namespace}\\Sql\\Predicate\\Predicate",
                $method,
                'S1',
                $comparisonTypes,
                minArguments: 3,
            );
        }

        $flags[] = new FlagNew("{$namespace}\\Sql\\Predicate\\Operator", 'S1', $comparisonTypes, minArguments: 4);
        $flags[] = new FlagNew("{$namespace}\\Sql\\Expression", 'R19', $expressionTypes, minArguments: 3);
        $flags[] = new FlagMethodCall("{$namespace}\\Sql\\Expression", 'setTypes', 'R19', $expressionTypes);
        $flags[] = new FlagMethodCall("{$namespace}\\Sql\\Expression", 'getTypes', 'R19', $expressionTypes);
        foreach (['setLeftType', 'getLeftType', 'setRightType', 'getRightType'] as $method) {
            $flags[] = new FlagMethodCall("{$namespace}\\Sql\\Predicate\\Operator", $method, 'R19', $operatorTypes);
        }

        foreach (['TYPE_IDENTIFIER', 'TYPE_VALUE', 'TYPE_LITERAL', 'TYPE_SELECT'] as $constant) {
            $flags[] = new FlagClassConstFetch(
                "{$namespace}\\Sql\\ExpressionInterface",
                $constant,
                'R18',
                $typeConstants,
            );
        }
    }

    $rectorConfig->ruleWithConfiguration(FlagUsageRector::class, $flags);
    $rectorConfig->rules([
        FlagTypedParameterRector::class,
        FlagNullComparisonRector::class,
        FlagInPredicateRector::class,
        WrapSelectValueRector::class,
    ]);
};
