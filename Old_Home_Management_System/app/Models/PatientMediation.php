<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientMediation extends Model
{
    protected $table = 'patient_medications';

    protected $primaryKey = 'MedicationID';

    public $timestamps = false;

    protected $fillable = [
        'MedicationName',
        'Schedule',
        'IsActive',
        'PatientID'
    ];

    public function patient()
    {
        return $this->belongsTo(
            Patient::class,
            'PatientID',
            'PatientID'
        );
    }
}
