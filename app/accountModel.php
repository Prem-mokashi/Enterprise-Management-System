<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class accountModel extends Model
{
    //
     public $table = "account_master";

 	protected $fillable = [
 		'am_bank_name',
     	'am_branch_name',
     	'am_account_type',
     	'am_account_no',
     	'am_ifsc_code'
    ];
}
