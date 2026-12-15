<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
	protected $fillable = [];
    public const PAYMENT_CHANNELS = ["credit_card","gopay","permata_va","bca_va","bni_va","bri_va","echannel","other_va","danamon_online","mandiri_clickpay","cimb_clicks","bca_klikbca","bca_klikpay","bri_epay","xl_tunai","indosat_dompetku","kioson",
    "Indomaret",
    "alfamart",
    "akulaku"];

    public const EXPIRY_DURATION = 1;
    public const EXPIRY_UNIT = 'days';

    public const CHALLENGE = 'challenge';
    public const SUCCESS = 'success';
    public const SETTLEMENT = 'settlement';
    public const PENDING = 'pending';
    public const DENY = 'deny';
    public const EXPIRE = 'expire';
    public const CANCEL = 'cancel';

    public const PAYMENTCODE = 'PAY';

    public static function generateCode()
    {
    	$dateCode = self::PAYMENTCODE.'/'.date('Ymd').'/'.\General::integerToRoman(date('m')).'/'.\General::integerToRoman(date('d')).'/';

    	$lastOrder = self::select([\DB::raw('MAX(payments.number) AS last_code')])
			->where('number', 'like', $dateCode . '%')
			->first();

		$lastOrderCode = !empty($lastOrder) ? $lastOrder['last_code'] : null;
		
		$orderCode = $dateCode . '00001';
		if ($lastOrderCode) {
			$lastOrderNumber = str_replace($dateCode, '', $lastOrderCode);
			$nextOrderNumber = sprintf('%05d', (int)$lastOrderNumber + 1);
			
			$orderCode = $dateCode . $nextOrderNumber;
		}

		if (self::_isOrderCodeExists($orderCode)) {
			return generateOrderCode();
		}

		return $orderCode;
    }
}
