<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Comment;

use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node\Stmt;
use Rector\NodeTypeResolver\Node\AttributeKey;

use function sprintf;

/**
 * Adds the TODO(phpdb-migration) docblocks that Flag and Rewrite, review rules leave above a statement.
 *
 * Rector runs each rule until the code stops changing, so a TODO is added only when the statement does not already
 * carry it. The TODO goes before any existing comments, so an existing docblock, such as an inline `@var`, stays the
 * statement's doc comment.
 *
 * @internal
 */
final class MigrationTodo
{
    private const string MARKER = 'TODO(phpdb-migration)';

    /**
     * Flags a statement whose fix depends on what the code meant. Returns false if it is already flagged.
     */
    public function flag(Stmt $stmt, string $findingId, string $message): bool
    {
        return $this->add($stmt, sprintf('/** %s %s: %s */', self::MARKER, $findingId, $message));
    }

    /**
     * Marks a rewritten statement for review. Returns false if it is already marked.
     */
    public function review(Stmt $stmt, string $findingId, string $message): bool
    {
        return $this->add($stmt, sprintf('/** %s %s: review %s */', self::MARKER, $findingId, $message));
    }

    private function add(Stmt $stmt, string $text): bool
    {
        $comments = $stmt->getComments();
        foreach ($comments as $comment) {
            if ($comment->getText() === $text) {
                return false;
            }
        }

        $stmt->setAttribute(AttributeKey::COMMENTS, [new Doc($text), ...$comments]);

        return true;
    }
}
