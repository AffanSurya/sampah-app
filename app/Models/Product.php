<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Product extends Model
{
    use HasFactory;
    protected $table = 'sampah';
    protected $fillable = [
        'tanggal',
        'lokasi',
        'petugas',
        'organik',
        'anorganik',
        'mix',
    ];
}