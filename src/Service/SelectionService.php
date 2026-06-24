<?php
namespace ItemSetSelections\Service;

use Doctrine\DBAL\Connection;
use Omeka\Api\Manager as ApiManager;
use Psr\Container\ContainerInterface;

class SelectionService
{
    private Connection $connection;
    private ApiManager $api;

    public function __construct(ContainerInterface $services)
    {
        $this->connection = $services->get('Omeka\Connection');
        $this->api = $services->get('Omeka\ApiManager');
    }

    public function selectionsFromQuery(array $query, int $limit = 4, int $minimumItems = 0, bool $randomize = false): array
    {
        $limit = max(0, min(200, $limit));
        $minimumItems = max(0, $minimumItems);
        $rows = $this->itemSetRows($query, $limit, $minimumItems, $randomize);
        $selections = [];
        foreach ($rows as $row) {
            $selections[] = [
                'id' => (int) $row['id'],
                'title' => (string) ($row['title'] ?: ('Item set #' . $row['id'])),
                'item_count' => (int) $row['item_count'],
                'thumbnail' => !empty($row['first_item_id']) ? $this->itemThumbnailUrl((int) $row['first_item_id']) : null,
            ];
        }

        return $selections;
    }

    private function itemSetRows(array $query, int $limit, int $minimumItems, bool $randomize): array
    {
        $params = ['resource_type' => 'Omeka\Entity\ItemSet'];
        $where = ['r.resource_type = :resource_type'];
        $propertyExpression = $this->propertyExpression($query['property'] ?? [], $params);
        if ($propertyExpression !== '') {
            $where[] = $propertyExpression;
        }

        $having = $minimumItems > 0 ? ' HAVING COUNT(DISTINCT iis.item_id) >= :minimum_items' : '';
        if ($minimumItems > 0) {
            $params['minimum_items'] = $minimumItems;
        }

        $orderBy = $randomize ? 'RAND()' : $this->orderBySql($query);
        $limitSql = $limit > 0 ? ' LIMIT ' . $limit : '';

        return $this->connection->fetchAllAssociative(
            'SELECT r.id, r.title, COUNT(DISTINCT iis.item_id) AS item_count, MIN(iis.item_id) AS first_item_id
             FROM resource r
             INNER JOIN item_item_set iis ON iis.item_set_id = r.id
             WHERE ' . implode(' AND ', $where) . '
             GROUP BY r.id, r.title' . $having . '
             ORDER BY ' . $orderBy . $limitSql,
            $params
        );
    }

    private function propertyExpression(array $properties, array &$params): string
    {
        $expression = '';
        $index = 0;
        foreach ($properties as $property) {
            if (!is_array($property) || empty($property['type'])) {
                continue;
            }

            $type = (string) $property['type'];
            $text = isset($property['text']) ? trim((string) $property['text']) : '';
            if ($text === '' && !in_array($type, ['ex', 'nex'], true)) {
                continue;
            }

            $positive = !in_array($type, ['neq', 'nin', 'nsw', 'new', 'nex'], true);
            if (!$positive) {
                $type = substr($type, 1);
            }
            if (!in_array($type, ['eq', 'in', 'sw', 'ew', 'ex'], true)) {
                continue;
            }

            $alias = 'v' . $index;
            $subWhere = ["$alias.resource_id = r.id"];
            if (!empty($property['property'])) {
                $param = 'property_' . $index;
                $subWhere[] = "$alias.property_id = :$param";
                $params[$param] = (int) $property['property'];
            }
            if ($type !== 'ex') {
                $param = 'text_' . $index;
                $subWhere[] = $this->valuePredicate($alias, $type, $param);
                $params[$param] = $this->valueParameter($text, $type);
            }

            $exists = 'EXISTS (SELECT 1 FROM value ' . $alias . ' WHERE ' . implode(' AND ', $subWhere) . ')';
            $current = $positive ? $exists : 'NOT ' . $exists;
            if ($expression === '') {
                $expression = $current;
            } elseif (($property['joiner'] ?? 'and') === 'or') {
                $expression = '(' . $expression . ' OR ' . $current . ')';
            } else {
                $expression = '(' . $expression . ' AND ' . $current . ')';
            }
            $index++;
        }

        return $expression;
    }

    private function valuePredicate(string $alias, string $type, string $param): string
    {
        $operator = $type === 'eq' ? '=' : 'LIKE';
        return "($alias.value $operator :$param OR $alias.uri $operator :$param)";
    }

    private function valueParameter(string $text, string $type): string
    {
        switch ($type) {
            case 'in':
                return '%' . $this->escapeLike($text) . '%';
            case 'sw':
                return $this->escapeLike($text) . '%';
            case 'ew':
                return '%' . $this->escapeLike($text);
            default:
                return $text;
        }
    }

    private function escapeLike(string $text): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $text);
    }

    private function orderBySql(array $query): string
    {
        $direction = strtolower((string) ($query['sort_order'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
        switch ($query['sort_by'] ?? 'title') {
            case 'created':
                return 'r.created ' . $direction . ', r.id ' . $direction;
            case 'modified':
                return 'r.modified ' . $direction . ', r.id ' . $direction;
            case 'id':
                return 'r.id ' . $direction;
            case 'title':
            default:
                return 'r.title ' . $direction . ', r.id ' . $direction;
        }
    }

    public function normalizeQueryString(string $queryString): array
    {
        parse_str($queryString, $query);
        return is_array($query) ? $query : [];
    }

    private function itemThumbnailUrl(int $itemId): ?string
    {
        try {
            $item = $this->api->read('items', $itemId)->getContent();
            return $item && method_exists($item, 'thumbnailDisplayUrl') ? $item->thumbnailDisplayUrl('square') : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
