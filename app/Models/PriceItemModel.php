<?php

namespace App\Models;

use CodeIgniter\Model;

class PriceItemModel extends Model
{
    protected $table         = 'price_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id', 'vendor_id', 'code', 'name', 'unit',
        'base_price', 'valid_from', 'valid_to', 'source',
    ];

    public function listWithRelations(): array
    {
        return $this->select('price_items.*, categories.name AS category_name, categories.code AS category_code, vendors.name AS vendor_name')
            ->join('categories', 'categories.id = price_items.category_id')
            ->join('vendors', 'vendors.id = price_items.vendor_id', 'left')
            ->orderBy('price_items.code', 'ASC')
            ->findAll();
    }
}
