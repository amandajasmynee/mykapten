<?php
namespace Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    // table yang sama dengan Laravel kamu kemarin
    protected $table = 'units';

    // kolom yang boleh diisi mass-assignment
    protected $fillable = ['kode_unit', 'nama_unit'];

    // kalau tabelmu tidak pakai timestamps otomatis Laravel
    public $timestamps = false;
}
