<?php

namespace App\Helper;

class ResponseHelper
{
    protected const SUCCESS_CODE = "0x200";
    protected const SUCCESS_STATUS = "Success";

    protected const UNAUTHORIZED_CODE = "0x0201";
    protected const UNAUTHORIZED_STATUS = "UNAUTHORIZED";

    protected const FAILED_CODE = "0x0202";
    protected const FAILED_STATUS = "FAILURE";

    protected const SOMETHING_WENT_WRONG_CODE = "0x0205";
    protected const SOMETHING_WENT_WRONG_STATUS = "SOMETHING_WENT_WRONG";

    protected const PENDING_CODE = "0x0206";
    protected const PENDING_STATUS = "PENDING";


    public static function success($msg = "Success",$data = [], $resCode = '200'){
        $res['statucCode'] = self::SUCCESS_CODE;
        $res['message'] = $msg;
        $res['status'] = self::SUCCESS_STATUS;

        if($data){
            $res['data'] = $data;
        }

        return response()->json($res,$resCode);
    }

    public static function failed($msg = "Failed",$data = [], $resCode = '202'){
        $res['statucCode'] = self::FAILED_CODE;
        $res['message'] = $msg;
        $res['status'] = self::FAILED_STATUS;

        if($data){
            $res['data'] = $data;
        }

        return response()->json($res,$resCode);
    }

    public static function unauthorized($message = 'Unauthorized', $data = [], $respCode = '401')
    {
        $res['statusCode'] = self::UNAUTHORIZED_CODE;
        $res["message"] = $message;
        $res["status"] = self::UNAUTHORIZED_STATUS;

        if ($data) {
            $res["data"] = $data;
        }

        return response()->json($res, $respCode);
    }

    public static function swwrong($message = 'Something Went Wrong', $data = [], $respCode = '200')
    {
        $res['statusCode'] = self::SOMETHING_WENT_WRONG_CODE;
        $res["status"] = self::SOMETHING_WENT_WRONG_STATUS;
        $res["message"] = $message;

        if ($data) {
            $res["data"] = $data;
        }

        return response()->json($res, $respCode);
    }

}
