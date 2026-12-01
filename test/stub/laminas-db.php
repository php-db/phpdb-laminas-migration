<?php

declare(strict_types=1);

namespace Laminas\Db\Sql {
    interface SqlInterface
    {
    }

    interface ExpressionInterface
    {
        public const TYPE_IDENTIFIER = 'identifier';
        public const TYPE_VALUE      = 'value';
        public const TYPE_LITERAL    = 'literal';
        public const TYPE_SELECT     = 'select';
    }

    abstract class AbstractExpression implements ExpressionInterface
    {
    }

    class Expression extends AbstractExpression
    {
        public function __construct($expression = '', $parameters = null, array $types = [])
        {
        }

        public function setTypes(array $types)
        {
        }

        public function getTypes()
        {
        }
    }

    class Select implements SqlInterface
    {
        public const JOIN_INNER = 'inner';

        protected $where;

        public function __construct($table = null)
        {
        }

        public function where($predicate)
        {
        }
    }

    class Where extends Predicate\Predicate
    {
    }

    class Having extends Predicate\Predicate
    {
    }
}

namespace Laminas\Db\Sql\Predicate {
    use Laminas\Db\Sql\AbstractExpression;
    use Laminas\Db\Sql\ExpressionInterface;

    interface PredicateInterface extends ExpressionInterface
    {
    }

    class PredicateSet implements PredicateInterface
    {
        public const OP_AND = 'AND';
    }

    class Predicate extends PredicateSet
    {
        public function equalTo($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function notEqualTo($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function lessThan($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function greaterThan($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function lessThanOrEqualTo($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function greaterThanOrEqualTo($left, $right, $leftType = self::TYPE_IDENTIFIER, $rightType = self::TYPE_VALUE)
        {
        }

        public function like($identifier, $like)
        {
        }

        public function notLike($identifier, $notLike)
        {
        }

        public function expression($expression, $parameters = null)
        {
        }

        public function isNull($identifier)
        {
        }

        public function in($identifier, $valueSet = null)
        {
        }

        public function notIn($identifier, $valueSet = null)
        {
        }

        public function between($identifier, $minValue, $maxValue)
        {
        }

        public function notBetween($identifier, $minValue, $maxValue)
        {
        }
    }

    class Expression extends \Laminas\Db\Sql\Expression implements PredicateInterface
    {
        public function __construct($expression = null, $valueParameter = null)
        {
        }
    }

    class Operator extends AbstractExpression implements PredicateInterface
    {
        public function __construct($left = null, $operator = '=', $right = null, $leftType = 'identifier', $rightType = 'value')
        {
        }

        public function setLeftType($type)
        {
        }

        public function getLeftType()
        {
        }

        public function setRightType($type)
        {
        }

        public function getRightType()
        {
        }
    }

    class In extends AbstractExpression implements PredicateInterface
    {
        public function __construct($identifier = null, $valueSet = null)
        {
        }
    }

    class NotIn extends In
    {
    }

    class Between extends AbstractExpression implements PredicateInterface
    {
        public function __construct($identifier = null, $minValue = null, $maxValue = null)
        {
        }
    }

    class NotBetween extends Between
    {
    }

    class Like extends AbstractExpression implements PredicateInterface
    {
        public function __construct($identifier = null, $like = null)
        {
        }
    }

    class NotLike extends Like
    {
    }
}

namespace Laminas\Db\Sql {
    class TableIdentifier
    {
        public function __construct($table, $schema = null)
        {
        }

        public function setTable($table)
        {
        }

        public function setSchema($schema)
        {
        }

        public function hasSchema()
        {
        }

        public function getSchema()
        {
        }
    }
}

namespace Laminas\Db\Adapter {
    class ParameterContainer
    {
        public function merge($parameters)
        {
        }

        public function setFromArray(array $data)
        {
        }

        public function offsetSet($name, $value, $errata = null, $maxLength = null)
        {
        }

        public function offsetGet($name)
        {
        }

        public function offsetSetErrata($name, $errata)
        {
        }
    }
}

namespace Laminas\Db\Adapter\Driver {
    interface DriverInterface
    {
        public function getDatabasePlatformName($nameFormat = 'camelCase');
    }
}

namespace Laminas\Db\Metadata\Object {
    class ColumnObject
    {
        public function isNullable()
        {
        }

        public function getIsNullable()
        {
        }
    }
}

namespace Laminas\Db\Sql {
    class Sql
    {
        public function __construct($adapter, $table = null, $sqlPlatform = null)
        {
        }

        public function getSqlStringForSqlObject($sqlObject, $platform = null)
        {
        }
    }

    class Literal implements ExpressionInterface
    {
        public function __construct($literal = '')
        {
        }
    }
}

namespace Laminas\Db\Sql\Ddl\Column {
    use Laminas\Db\Sql\ExpressionInterface;

    interface ColumnInterface extends ExpressionInterface
    {
    }

    class Column implements ColumnInterface
    {
        public function __construct($name = null, $nullable = false, $default = null, array $options = [])
        {
        }

        public function setDefault($default)
        {
        }

        public function setOption($name, $value)
        {
        }

        public function setOptions(array $options)
        {
        }
    }

    class Timestamp extends Column
    {
    }

    class Varchar extends Column
    {
        public function __construct($name, $length = null, $nullable = false, $default = null, array $options = [])
        {
        }
    }
}

namespace Laminas\Db\ResultSet {
    interface ResultSetInterface extends \Countable, \Traversable
    {
        public function initialize($dataSource);

        public function getFieldCount();
    }

    abstract class AbstractResultSet implements \Iterator, ResultSetInterface
    {
        public function initialize($dataSource)
        {
        }

        public function getFieldCount()
        {
        }

        public function current()
        {
        }

        public function toArray()
        {
        }

        public function next(): void
        {
        }

        public function key(): mixed
        {
        }

        public function valid(): bool
        {
        }

        public function rewind(): void
        {
        }

        public function count(): int
        {
        }
    }

    class ResultSet extends AbstractResultSet
    {
        public function setArrayObjectPrototype($arrayObjectPrototype)
        {
        }
    }
}
