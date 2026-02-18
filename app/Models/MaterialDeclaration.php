<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialDeclaration extends Model
{

    protected $fillable = [
        'user_id',
        'material_name',
        'serial_number',
        'quantite' => 1,
        'status' => 'en attente',
        'action_date',
        'comment',
        'attachment_path',
        'reference',
        'location',
        'issue_description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}



