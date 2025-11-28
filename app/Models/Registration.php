<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'registration_date',
        'father_name',
        'village_id',
        'ethnic_id',
        'religion_id',
        'education_id',
        'position_id',
        'previous_occupation',
        'height_feet',
        'height_inches',
        'tawai_number',
        'birthmark',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    public function village()    { return $this->belongsTo(Village::class); }
    public function ethnic()     { return $this->belongsTo(Ethnic::class); }
    public function religion()   { return $this->belongsTo(Religion::class); }
    public function education()  { return $this->belongsTo(Education::class); }
    public function position()   { return $this->belongsTo(Position::class); }
}
