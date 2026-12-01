<?php

namespace Application\Model;

use Laminas\Db\Sql\Exception\ExceptionInterface;
use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Predicate;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Sql;
use Laminas\Db\Sql\Where;
use RuntimeException;

class AlbumTable
{
    public function __construct(private Sql $sql)
    {
    }

    public function fetchUnreleased(Where $where, ?string $label): string
    {
        $select = new Select('album');
        $select->join('artist', 'album.artist_id = artist.id', ['name'], Select::JOIN_OUTER_LEFT);

        $where->equalTo('released_at', null);
        $where->notEqualTo('label', $label);
        $where->equalTo('album.artist_id', 'artist.id', Predicate::TYPE_IDENTIFIER, Predicate::TYPE_IDENTIFIER);
        $where->expression('UPPER(?) = ?', [['title' => 'identifier'], 'ABBEY ROAD']);
        $where->in('genre_id');

        $select->where($where);

        try {
            return $this->sql->getSqlStringForSqlObject($select);
        } catch (ExceptionInterface $e) {
            throw new RuntimeException('Could not build the album query', 0, $e);
        }
    }

    public function fetchTopSellers(Where $where, Select $bestSellers): void
    {
        $where->equalTo('id', $bestSellers);
        $where->in('id', [1, 2, new Expression('MAX(id)')]);
    }
}
