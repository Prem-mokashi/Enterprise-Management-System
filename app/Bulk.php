<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Bulk extends Model
{
    protected $table = 'student_details';
    protected $fillable = [
        'sd_name', 'sd_email', 'sd_mobile_no', 'sd_qualification', 'sd_college_name', 'sd_department', 'sd_sem', 'sd_reg_date', 'sd_user_name', 'sd_user_email', 'sd_workshop_id'
    ];
}