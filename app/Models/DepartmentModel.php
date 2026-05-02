<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table         = 'departments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name'];

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]|is_unique[departments.name,id,{id}]',
    ];

    public function getAllNames(): array
    {
        return array_column($this->orderBy('name', 'ASC')->findAll(), 'name');
    }
}
