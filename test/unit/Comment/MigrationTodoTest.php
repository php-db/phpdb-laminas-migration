<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Comment;

use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Expression;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function array_map;

#[Group('unit')]
final class MigrationTodoTest extends TestCase
{
    #[Test]
    public function flagAddsADifferentTodoForAnotherFinding(): void
    {
        $stmt = new Expression(new Variable('a'));
        $todo = new MigrationTodo();
        $todo->flag($stmt, 'R10', 'use isNull()');

        static::assertTrue($todo->flag($stmt, 'R11', 'use Argument\Identifier'));
        static::assertCount(2, $stmt->getComments());
    }

    #[Test]
    public function flagAddsTodoDocblock(): void
    {
        $stmt = new Expression(new Variable('a'));

        static::assertTrue((new MigrationTodo())->flag($stmt, 'R10', 'use isNull()'));
        static::assertSame(['/** TODO(phpdb-migration) R10: use isNull() */'], $this->commentTexts($stmt));
    }

    #[Test]
    public function flagDoesNotRepeatAnExistingTodo(): void
    {
        $stmt = new Expression(new Variable('a'));
        $todo = new MigrationTodo();
        $todo->flag($stmt, 'R10', 'use isNull()');

        static::assertFalse($todo->flag($stmt, 'R10', 'use isNull()'));
        static::assertCount(1, $stmt->getComments());
    }

    #[Test]
    public function reviewAddsReviewTodoDocblock(): void
    {
        $stmt = new Expression(new Variable('a'));

        static::assertTrue((new MigrationTodo())->review($stmt, 'R32', 'now catches every phpdb exception'));
        static::assertSame(
            ['/** TODO(phpdb-migration) R32: review now catches every phpdb exception */'],
            $this->commentTexts($stmt),
        );
    }

    #[Test]
    public function reviewDoesNotRepeatAnExistingTodo(): void
    {
        $stmt = new Expression(new Variable('a'));
        $todo = new MigrationTodo();
        $todo->review($stmt, 'R32', 'check the catch');

        static::assertFalse($todo->review($stmt, 'R32', 'check the catch'));
        static::assertCount(1, $stmt->getComments());
    }

    #[Test]
    public function todoGoesBeforeExistingCommentsSoTheExistingDocblockStaysTheDocComment(): void
    {
        $existing = new Doc('/** @var int $a */');
        $stmt     = new Expression(new Variable('a'), ['comments' => [new Comment('// keep'), $existing]]);

        (new MigrationTodo())->flag($stmt, 'R10', 'use isNull()');

        static::assertSame(
            ['/** TODO(phpdb-migration) R10: use isNull() */', '// keep', '/** @var int $a */'],
            $this->commentTexts($stmt),
        );
        static::assertSame($existing, $stmt->getDocComment());
    }

    /**
     * @return list<string>
     */
    private function commentTexts(Stmt $stmt): array
    {
        return array_map(static fn(Comment $comment): string => $comment->getText(), $stmt->getComments());
    }
}
