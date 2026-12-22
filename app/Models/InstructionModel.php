<?php

namespace App\Models;

use CodeIgniter\Model;

class InstructionModel extends Model
{
    protected $table         = 'instructions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['recipe_id', 'step_number', 'instruction_description'];
}