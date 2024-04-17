<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sspcnayPersonals extends Connection2
{
    use HasFactory;

    protected $table = 'personals';

    protected $fillable = [
        'Nom',
        'ApePat',
        'ApeMat',
        'FecNacPol',
        'Nacionalidad',
        'EntNac',
        'MunNac',
        'LocNac',
        'Peso',
        'Estatura',
        'Sexo',
        'TipSan',
        'ViveCon',
        'EstCiv',
        'GrpInd',
        'FolINE',
        'Idciu_ine',
        'CURP',
        'AFORE',
        'RFC',
        'Homoclave',
        'NSS',
        'CSMNum',
        'Pasaporte',
        'ExiLic',
        'ClaseLinMan',
        'NoLinMan',
        'Vigencia',
        'DocExt',
        'EstSalud',
        'EC',
        'PracDep',
        'ClubSD',
        'Pasatiempo',
        'MetaVida',
        'foto',
        'statusPer',
        'CapAlmPer',
        'ideAspi'
    ];
}
