<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parkir extends Model
{
  protected $fillable = [
    'user_id',
    'jenis_kendaraan',
    'plat_nomor',
    'tarif',
    'waktu_mulai',
    'waktu_selesai',
    'total_biaya',
    'status',
    'slot_id'
  ];

  /**
   * Cast timestamp fields to Carbon instances.
   */
  protected $casts = [
    'waktu_mulai' => 'datetime',
    'waktu_selesai' => 'datetime',
  ];

  /**
   * Relation to assigned Slot
   */
  public function slot()
  {
    return $this->belongsTo(\App\Models\Slot::class, 'slot_id');
  }

  /**
   * Relation to User (owner of parking)
   */
  public function user()
  {
    return $this->belongsTo(\App\Models\User::class);
  }

  /**
   * Mutator untuk plat_nomor - otomatis uppercase
   */
  public function setPlatNomorAttribute($value)
  {
    $this->attributes['plat_nomor'] = strtoupper($value);
  }

  /**
   * Accessor untuk plat_nomor - tampilkan uppercase
   */
  public function getPlatNomorAttribute($value)
  {
    return strtoupper($value);
  }}