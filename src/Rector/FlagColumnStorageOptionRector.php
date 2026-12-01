<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Scalar\String_;

use function in_array;
use function str_replace;
use function strtolower;
use function strtoupper;
use function trim;

/**
 * R26: flags a MySQL `storage` or `column_format` column option whose value phpdb-mysql rejects.
 *
 * laminas-db rendered any value, for example `STORAGE TAPE`. phpdb-mysql accepts only the keywords its enums
 * declare and throws a ValueError for anything else. Known keywords, in any case, are left alone.
 *
 * Options reach a column three ways (constructor, setOption() and setOptions()), and each needs its own check, which
 * takes the class over the complexity limit.
 *
 * @internal
 *
 * @mago-expect lint:cyclomatic-complexity
 */
final class FlagColumnStorageOptionRector extends AbstractFlagRector
{
    private const array COLUMN_CLASSES = [
        'Laminas\Db\Sql\Ddl\Column\ColumnInterface',
        'PhpDb\Sql\Ddl\Column\ColumnInterface',
    ];

    /** Accepted keywords by normalised option name, as phpdb-mysql's StorageEnum and ColumnFormatEnum declare them */
    private const array KEYWORDS = [
        'storage'      => ['DISK', 'MEMORY'],
        'columnformat' => ['FIXED', 'DYNAMIC', 'DEFAULT'],
        'format'       => ['FIXED', 'DYNAMIC', 'DEFAULT'],
    ];

    private const string MESSAGE =
        'phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC'
            . ' or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written.';

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        if (! $expr instanceof CallLike || $expr->isFirstClassCallable() || ! $this->isColumnOptionCall($expr)) {
            return [];
        }

        $arguments = $expr->getArgs();
        $invalid   = $expr instanceof MethodCall && $this->isName($expr->name, 'setOption')
            ? $this->isInvalid($arguments[0]->value ?? null, $arguments[1]->value ?? null)
            : $this->hasInvalidOption($arguments);

        return $invalid ? [new Todo('R26', self::MESSAGE)] : [];
    }

    /**
     * Whether any array argument holds an invalid option.
     *
     * @param array<array-key, Arg> $arguments
     */
    private function hasInvalidOption(array $arguments): bool
    {
        foreach ($arguments as $argument) {
            if (! $argument->value instanceof Array_) {
                continue;
            }

            foreach ($argument->value->items as $item) {
                if ($this->isInvalid($item->key, $item->value)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function isColumnOptionCall(CallLike $call): bool
    {
        return match (true) {
            $call instanceof New_       => $this->isObjectOfAny($call, self::COLUMN_CLASSES),
            $call instanceof MethodCall => $this->isNames($call->name, ['setOption', 'setOptions'])
                && $this->isObjectOfAny($call->var, self::COLUMN_CLASSES),
            default                     => false,
        };
    }

    /**
     * Whether a literal option name and value pair has a keyword phpdb-mysql rejects.
     */
    private function isInvalid(?Expr $name, ?Expr $value): bool
    {
        if (! $name instanceof String_ || ! $value instanceof String_) {
            return false;
        }

        $keywords =
            self::KEYWORDS[strtolower(str_replace(['-', '_', ' '], replace: '', subject: $name->value))] ?? null;

        return null !== $keywords && ! in_array(strtoupper(trim($value->value)), $keywords, strict: true);
    }
}
