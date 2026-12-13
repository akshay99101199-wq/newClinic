<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VoucherNo extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'txnNo',
        'vNo',
        'txn_date',
        'txnType',
        'module',
        'type',
        'narration',
        'fyear_id',
        'branch_id',
        'created_id',
        'updated_id',
        'approved_id',
        'deleted_id',
    ];

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    protected $dates = ['deleted_at'];

    public $with = ['voucherDetails'];

    // public static function generateVoucherNo($type){
    //     if ($type == 'Cash') {
    //         $prefix = 'CP';
    //         $startNumber = 100001;
    //     } elseif ($type == 'Bank') {
    //         $prefix = 'BP';
    //         $startNumber = 200001;
    //     } else {
    //         $prefix = 'TR';
    //         $startNumber = 300001;
    //     }

    //     $lastVoucher = self::withTrashed()
    //         ->where('vNo', 'LIKE', $prefix . '%')
    //         ->orderBy('id', 'desc')
    //         ->first();

    //     if (!$lastVoucher) {
    //         return $prefix . $startNumber;
    //     }

    //     // Correct column
    //     $lastNumber = (int) str_replace($prefix, '', $lastVoucher->vNo);
    //     $nextNumber = $lastNumber + 1;

    //     return $prefix . $nextNumber;
    // }

    public static function generateVoucherNo($type){
        if ($type == 'Cash') {
            $prefix = 'CP';
        } elseif ($type == 'Bank') {
            $prefix = 'BP';
        } else {
            $prefix = 'TR';
        }

        $vouchers = self::withTrashed()
            ->where('vNo', 'LIKE', $prefix . '%')
            ->pluck('vNo')
            ->toArray();

        $numbers = [];
        foreach ($vouchers as $v) {
            $num = (int) str_replace($prefix, '', $v);
            if ($num > 0) {
                $numbers[] = $num;
            }
        }

        sort($numbers);
        $next = 1;
        foreach ($numbers as $n) {
            if ($n == $next) {
                $next++;
            } else {
                break;
            }
        }
        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    public function voucherDetails(){
        return $this->hasMany(VoucherDetail::class,'vou_Id','id');
    }
}
