<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->name;
    }
}
