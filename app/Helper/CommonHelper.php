<?php

namespace App\Helper;

use Illuminate\Support\Facades\Mail;

class CommonHelper
{
        public static function mail($view, $data, $mailto, $name, $mailvia, $namevia, $subject)
        {
            $check = Mail::send($view, $data, function($message) use($mailto, $name, $mailvia, $namevia, $subject) {
                $message->to($mailto, $name)->subject($subject);
                $message->from($mailvia, $namevia);
            });
            return "success";
        }
//     public static function mail(
//     $view,
//     $data,
//     $mailto,
//     $name,
//     $mailvia,
//     $namevia,
//     $subject
// ) {
//     Mail::send($view, $data, function ($message) use (
//         $mailto,
//         $name,
//         $subject
//     ) {
//         $message->from(
//             env('MAIL_USERNAME'),
//             env('MAIL_FROM_NAME')
//         );

//         $message->to($mailto, $name);
//         $message->subject($subject);
//     });

//     return "success";
// }

    public static function encrypt($plainText, $key)
    {
        $secretKey = CommonHelper::hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $secretKey, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }

    public static function hextobin($hexString)
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }

            $count += 2;
        }
        return $binString;
    }

}
