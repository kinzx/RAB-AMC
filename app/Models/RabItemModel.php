<?php

namespace App\Models;

use CodeIgniter\Model;

class RabItemModel extends Model
{
    protected $table         = 'rab_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'rab_header_id', 'category_id', 'price_item_id', 'ahsp_template_id',
        'description', 'volume', 'unit', 'unit_price', 'subtotal', 'sort_order',
    ];

    public function listForHeader(int $rabHeaderId): array
    {
        return $this->select('rab_items.*, categories.code AS category_code, categories.name AS category_name, categories.group AS category_group')
            ->join('categories', 'categories.id = rab_items.category_id')
            ->where('rab_header_id', $rabHeaderId)
            ->orderBy('categories.code', 'ASC')
            ->orderBy('rab_items.sort_order', 'ASC')
            ->orderBy('rab_items.id', 'ASC')
            ->findAll();
    }
}
