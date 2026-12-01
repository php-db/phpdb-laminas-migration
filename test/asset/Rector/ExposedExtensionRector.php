<?php

declare(strict_types=1);

namespace PhpDbTestAsset\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\Rector\AbstractExtensionRector;
use PhpDb\LaminasMigration\ValueObject\PhpDbSignatures;
use PhpParser\Node;

/**
 * Exposes AbstractExtensionRector's signature lookup, so that its unconfigured state can be tested.
 */
final class ExposedExtensionRector extends AbstractExtensionRector
{
    public function exposedSignatures(): PhpDbSignatures
    {
        return $this->signatures();
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        return null;
    }
}
