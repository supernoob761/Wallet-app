<?php

namespace App\Models;

use App\Core\BaseModel;
use PDO;

class Category extends BaseModel
{
    public function all()
    {
        return $this->db
            ->query("SELECT * FROM categories")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}
