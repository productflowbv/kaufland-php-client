<?php

namespace ProductFlow\KauflandPhpClient\Resources;

use ProductFlow\KauflandPhpClient\Exceptions\KauflandException;

class VolumeDiscount extends Model
{
    /**
     * @return array
     * @throws KauflandException
     */
    public function list(): array
    {
        return $this->connection->request('GET', 'volume-discounts', ['query' => $this->getQuery()]);
    }

    /**
     * Creates up to 500 volume discounts. One invalid entry fails the whole request.
     *
     * @param array $volume_discounts
     * @return array
     * @throws KauflandException
     */
    public function create(array $volume_discounts): array
    {
        return $this->connection->request('POST', 'volume-discounts', ['body' => ['volume_discounts' => $volume_discounts]]);
    }

    /**
     * Activates, deactivates or deletes up to 2000 volume discounts. Items that can't make the transition are skipped.
     *
     * @param string $status active, inactive or deleted
     * @param array $items each item has one of: id_volume_discount, id_product, ean
     * @return array
     * @throws KauflandException
     */
    public function updateStatus(string $status, array $items): array
    {
        return $this->connection->request('PATCH', 'volume-discounts', ['body' => ['status' => $status, 'items' => $items]]);
    }
}
