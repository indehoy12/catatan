<?php

namespace App\Models;

use CodeIgniter\Model;

class NominalPresetModel extends Model
{
    protected $table         = 'nominal_presets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['amount', 'label', 'type', 'sort_order', 'is_active'];
    protected $useTimestamps = false;

    public function getActive(string $type = 'both'): array
    {
        return $this->where('is_active', 1)
                    ->groupStart()
                        ->where('type', $type)
                        ->orWhere('type', 'both')
                    ->groupEnd()
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }
}
