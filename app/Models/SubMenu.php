<?php

namespace App\Models;

use App\Enums\JenisFiturEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubMenu extends Model
{
    use HasFactory;

    protected $table = "sub_menu";
    protected $guarded = ["id"];


    // Accessor
    public function getIsPdfViewerAttribute()
    {
        return $this->type == JenisFiturEnum::PDF_VIEWER->value;
    }

    public function getIsSubmenuAttribute()
    {
        return $this->type == JenisFiturEnum::SUB_MENU->value;
    }
    // End Accessor

}
