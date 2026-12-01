<?php

namespace Application\Model;

use PhpDb\Sql\Sql;
use PhpDb\Sql\Where;
use PhpDb\Sql\Select;
use PhpDb\Exception\ExceptionInterface;
use PhpDb\Sql\Expression;
use Laminas\Db\Sql\Predicate\Predicate;
use RuntimeException;

class AlbumTable
{
    public function __construct(private Sql $sql)
    {
    }

    public function fetchUnreleased(Where $where, ?string $label): string
    {
        $select = new Select('album');
        $select->join('artist', 'album.artist_id = artist.id', ['name'], Select::JOIN_LEFT_OUTER);

        /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
        $where->equalTo('released_at', null);
        /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
        $where->notEqualTo('label', $label);
        /** TODO(phpdb-migration) R18: The TYPE_* constants are removed. Use the matching Argument class instead. */
        /** TODO(phpdb-migration) S1: The type arguments are removed. Wrap an identifier in Argument\Identifier or a value in Argument\Value instead. */
        $where->equalTo('album.artist_id', 'artist.id', Predicate::TYPE_IDENTIFIER, Predicate::TYPE_IDENTIFIER);
        /** TODO(phpdb-migration) S2: Typed parameters, [value => type], are not supported. Wrap the value in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select. */
        $where->expression('UPPER(?) = ?', [['title' => 'identifier'], 'ABBEY ROAD']);
        /** TODO(phpdb-migration) R12: in() requires its value set in phpdb. Pass the values, a Select or an Argument in the same call. */
        $where->in('genre_id');

        $select->where($where);

        /** TODO(phpdb-migration) R32: review whether this catch should handle every phpdb exception, not only those of one component. If not, catch the specific exception classes instead. */
        try {
            return $this->sql->buildSqlString($select);
        } catch (ExceptionInterface $e) {
            throw new RuntimeException('Could not build the album query', 0, $e);
        }
    }

    public function fetchTopSellers(Where $where, Select $bestSellers): void
    {
        $where->equalTo('id', new \PhpDb\Sql\Argument\Select($bestSellers));
        /** TODO(phpdb-migration) R9: An Expression inside an in() value list is a TypeError in phpdb. Build the condition with expression() instead. */
        $where->in('id', [1, 2, new Expression('MAX(id)')]);
    }
}
