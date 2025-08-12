<?php

namespace App\Models\Profile;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $table='profiles';
    protected $fillable=['full_name','user_id','email','phone','address','bio','profile_image','hobbies','date_of_birth'];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
