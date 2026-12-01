<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Scalar\String_;

use function in_array;

/**
 * R1 to R3: flags adapter configuration in the shape laminas-db read.
 *
 * R1 is `new Adapter([...])`, which phpdb no longer accepts. R2 and R3 are a `'db'` config key holding laminas-db's
 * adapter settings, which phpdb reads from `AdapterInterface::class` in a different shape. The right rewrite depends
 * on the driver, so nothing is rewritten.
 *
 * @internal
 */
final class FlagAdapterConfigRector extends AbstractFlagRector
{
    private const array ADAPTER_CLASSES = ['Laminas\Db\Adapter\Adapter', 'PhpDb\Adapter\Adapter'];

    /** Keys that only laminas-db adapter config has under 'db' */
    private const array ADAPTER_CONFIG_KEYS = ['driver', 'dsn', 'adapters'];

    private const string CONSTRUCTOR_MESSAGE =
        'The Adapter no longer accepts a config array. Build it from a driver'
            . ' and platform, or get it from the container; see the configuration page of the migration docs.';

    private const string CONFIG_KEY_MESSAGE =
        "phpdb reads adapter config from AdapterInterface::class, not 'db', and"
            . " nests connection settings under 'connection'; see the configuration page of the migration docs.";

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        return match (true) {
            $expr instanceof New_ && $this->isAdapterFromArray($expr)    => [new Todo('R1', self::CONSTRUCTOR_MESSAGE)],
            $expr instanceof Array_ && $this->hasAdapterConfigKey($expr) => [new Todo('R2', self::CONFIG_KEY_MESSAGE)],
            default                                                      => [],
        };
    }

    /**
     * Whether the array has a 'db' key holding an array with one of laminas-db's adapter config keys.
     */
    private function hasAdapterConfigKey(Array_ $array): bool
    {
        foreach ($array->items as $item) {
            if (
                'db' === $this->stringKey($item)
                && $item->value instanceof Array_
                && $this->hasAdapterKey($item->value)
            ) {
                return true;
            }
        }

        return false;
    }

    private function hasAdapterKey(Array_ $array): bool
    {
        foreach ($array->items as $item) {
            if (in_array($this->stringKey($item), self::ADAPTER_CONFIG_KEYS, strict: true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether this creates an Adapter from something that may be an array.
     */
    private function isAdapterFromArray(New_ $new): bool
    {
        $driver = $this->argumentAt($new, 0);

        return (
            null !== $driver
                && $this->isNames($new->class, self::ADAPTER_CLASSES)
                && ! $this->getType($driver)->isArray()->no()
        );
    }

    private function stringKey(ArrayItem $item): ?string
    {
        return $item->key instanceof String_ ? $item->key->value : null;
    }
}
