<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model { protected $fillable = ['nama_pelanggan', 'meja', 'detail_pesanan', 'total_harga', 'metode_pembayaran', 'status', 'snap_token']; }
