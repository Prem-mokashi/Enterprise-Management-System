<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class BulkProduct extends Model
{
    protected $table = 'product_title_master';
    protected $fillable = [
        'ptm_product_title', 'ptm_user_name', 'ptm_user_email'
    ];
}