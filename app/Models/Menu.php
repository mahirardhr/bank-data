<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = "menu";
    protected $guarded = ["id"];


    // Relation
    public function submenu()
    {
        return $this->hasMany(SubMenu::class, "menu_id", "id");
    }
    // End Relation


    // Scope Query
    public function scopeIsActiveMenu($query)
    {
        return $query->where('is_aktif', true);
    }
    // End Scope Query


    // Accessor
    public function getLinkImageAttribute()
    {
        // return 
    }
    // End Accessor


    public function getRouteKeyName()
    {
        return "slug";
    }

}
