<?php

namespace App\Models;

use CodeIgniter\Model;

class PriceItemHistoryModel extends Model
{
    protected $table         = 'price_item_histories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['price_item_id', 'old_price', 'new_price', 'changed_at', 'changed_by'];

    public function listForItem(int $priceItemId): array
    {
        return $this->select('price_item_histories.*, users.username AS changed_by_name')
            ->join('users', 'users.id = price_item_histories.changed_by', 'left')
            ->where('price_item_id', $priceItemId)
            ->orderBy('changed_at', 'DESC')
            ->findAll();
    }
}
