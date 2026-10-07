<?php
namespace App\Http\Controllers\Admin;

use App\Helper\CommonHelper;
use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\FinancialYear;
use App\Models\GerenalSetting;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class UserController extends Controller
{
    public function index()
    {
        $data['financialYears'] = FinancialYear::where('status', 'Active')->orderBy('fy_name', 'DESC')->get();
        return view('portal.auth.signin', $data);
    }

    public function authLogin(Request $post)
    {
        try {
            $rules = [
                "financialYears" => "required|exists:financial_years,id",
                "mobile"         => "required|exists:users,mobile",
                "password"       => "required",
            ];

            $validator = Validator::make($post->all(), $rules);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user          = User::where('mobile', $post->mobile)->first();
            $financialYear = FinancialYear::find($post->financialYears);
            $company       = Company::where('id', $user->clinic_id)->where('status','active')->first();
            if (! $company) {
                return ResponseHelper::failed('Your branch is currently closed. Please contact your administrator.');
            }

            $otprequired   = GerenalSetting::where('type', 'loginotp')->first();
            $sendname      = env('MAIL_USERNAME');
            $sendmail      = env('MAIL_FROM_NAME');

            if (! $financialYear) {
                return ResponseHelper::failed('Please select valid session');
            }

            if (! Hash::check($post->password, $user->password)) {
                return ResponseHelper::failed('Username or password is incorrect');
            }

            if ($user->status !== "active") {
                return ResponseHelper::failed('Your account currently de-activated, please contact administrator');
            }

            $geoLocation = null;
            if ($post->latitude && $post->longitude) {
                $geoLocation = $post->latitude . ',' . $post->longitude;
            }

            $log['ipAddress']   = $post->ip();
            $log['userAgent']   = $post->server('HTTP_USER_AGENT');
            $log['userId']      = $user->id;
            $log['geoLocation'] = $geoLocation;
            $log['url']         = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            $log['parameters']  = 'portal';
            DB::table('activitylogs')->insert($log);

            session(['fYId' => $financialYear->id, 'FyStartDate' => $financialYear->start_date, 'FyEndDate' => $financialYear->end_date, 'branchId' => $user->branchId, 'userId' => $user->id]);

            if ($otprequired->value == "yes") {
                if ($post->has('otp') && $post->otp == "resend") {
                    $otp = rand(111111, 999999);
                    try {
                        $mail = CommonHelper::mail('portal.mail.loginotp', ["otp" => $otp, "name" => $user->name, "subhead" => "Login OTP", "clinicname" => $sendname, "clinicemail" => $sendmail, "clinicno" => $company->phone_no], $user->email, $user->name, $sendname, $sendmail, "Login Otp");
                    } catch (Throwable $e) {
                        Log::error('OTP Mail Error', [
                            'message' => $e->getMessage(),
                        ]);
                        $mail = "fail";
                    }
                    if ($mail == "success") {
                        User::where('mobile', $post->mobile)->update(['otpverify' => CommonHelper::encrypt($otp, "sdsada7657hgfh$$&7678"), 'otpresend' => $user->otpresend + 1, 'otpdate' => date('Y-m-d')]);
                        return response()->json(['status' => 'otpsent'], 200);
                    }
                    return response()->json(['status' => 'Please contact your service provider'], 400);

                }

                if ($post->has('otp') && $post->otp != "resend") {
                    if (Auth::attempt(['mobile' => $post->mobile, 'password' => $post->password, 'otpverify' => CommonHelper::encrypt($post->otp, "sdsada7657hgfh$$&7678"), 'status' => "active"])) {
                        return response()->json(['status' => 'Login'], 200);
                    }
                    return response()->json(['status' => 'Please provide correct otp'], 400);
                }

                $otp = rand(111111, 999999);

                try {
                    $mail = CommonHelper::mail('portal.mail.loginotp', ["otp" => $otp, "name" => $user->name, "subhead" => "Login OTP", "clinicname" => $sendname, "clinicemail" => $sendmail, "clinicno" => $company->phone_no], $user->email, $user->name, $sendname, $sendmail, "Login Otp");
                } catch (Throwable $e) {
                    Log::error('OTP Mail Error', [
                        'message' => $e->getMessage(),
                    ]);
                    $mail = "fail";
                }
                if ($mail == "success") {
                    User::where('mobile', $post->mobile)->update(['otpverify' => CommonHelper::encrypt($otp, "sdsada7657hgfh$$&7678"), 'otpdate' => date('Y-m-d')]);
                    return response()->json(['status' => 'otpsent'], 200);
                } else {
                    return response()->json(['status' => 'Please contact your service provider'], 400);
                }

                if (Auth::attempt(['mobile' => $post->mobile, 'password' => $post->password, 'otpverify' => CommonHelper::encrypt($post->otp, "sdsada7657hgfh$$&7678"), 'status' => "active"])) {
                    return response()->json(['status' => 'Login'], 200);
                } else {
                    return response()->json(['status' => 'Please provide correct otp'], 400);
                }

            } else {
                if (Auth::attempt(['mobile' => $post->mobile, 'password' => $post->password, 'status' => "active"])) {
                    return response()->json(['status' => 'Login'], 200);
                } else {
                    return response()->json(['status' => 'Something went wrong, please contact administrator'], 400);
                }
            }

        } catch (Exception $e) {
            return ResponseHelper::failed($e->getMessage());
        }
    }

    public function dashboard()
    {

        return view('portal.home');
    }

    public function logout(Request $post)
    {
        Auth::guard()->logout();
        $post->session()->invalidate();
        return redirect('login');
    }

    public function forgetIndex()
    {
        return view('portal.auth.forgetpassword');
    }

    public function resetPassword(Request $post)
    {
        try {
            $rules = [
                'type'  => 'required',
                'email' => 'required|email',
            ];

            $validator = Validator::make($post->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $email = $post->email;
            $user  = User::where('email', $email)->first();

            if (! $user) {
                return response()->json([
                    'status'  => 'ERR',
                    'message' => "You aren't registered with us",
                ], 400);
            }

            if ($post->type == 'request') {

                $company = Company::where('id', $user->clinic_id)->first();

                $sendname = env('MAIL_USERNAME');
                $sendmail = env('MAIL_FROM_NAME');

                $otp = rand(111111, 999999);
                session([
                    'reset_password_otp'      => $otp,
                    'reset_password_email'    => $email,
                    'reset_password_otp_time' => now(),
                    'reset_password_verified' => false,
                ]);

                try {

                    $mail = CommonHelper::mail(
                        'portal.mail.forgetpassword',
                        [
                            'otp'         => $otp,
                            'name'        => $user->name,
                            'subhead'     => 'Reset Password',
                            'clinicname'  => $sendname,
                            'clinicemail' => $sendmail,
                            'clinicno'    => $company->phone_no ?? '',
                        ],
                        $user->email,
                        $user->name,
                        $sendname,
                        $sendmail,
                        'Reset Password'
                    );

                } catch (Throwable $e) {

                    Log::error('OTP Mail Error', [
                        'message' => $e->getMessage(),
                    ]);

                    $mail = 'fail';
                }

                if ($mail == 'success') {
                    return response()->json([
                        'status'  => 'otpsent',
                        'message' => 'OTP sent successfully',
                    ], 200);
                }

                return response()->json([
                    'status'  => 'ERR',
                    'message' => 'Unable to send OTP',
                ], 400);
            }

            if ($post->type == 'verify') {

                $sessionEmail = session('reset_password_email');
                $sessionOtp   = session('reset_password_otp');
                $otpTime      = session('reset_password_otp_time');

                if (! $sessionEmail || ! $sessionOtp) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'OTP expired. Please request a new OTP.',
                    ], 400);
                }

                if ($sessionEmail != $email) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'Invalid request.',
                    ], 400);
                }

                if ($otpTime && now()->diffInMinutes($otpTime) > 10) {

                    session()->forget([
                        'reset_password_otp',
                        'reset_password_email',
                        'reset_password_otp_time',
                        'reset_password_verified',
                    ]);

                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'OTP expired. Please request a new OTP.',
                    ], 400);
                }

                if ((string) $post->otp !== (string) $sessionOtp) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'Invalid OTP.',
                    ], 400);
                }

                session([
                    'reset_password_verified' => true,
                ]);

                return response()->json([
                    'status'  => 'verified',
                    'message' => 'OTP verified successfully',
                ], 200);
            }

            if ($post->type == 'reset') {

                if (! session('reset_password_verified')) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'Please verify OTP first.',
                    ], 400);
                }

                if (session('reset_password_email') != $email) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'Invalid reset request.',
                    ], 400);
                }

                $validator = Validator::make($post->all(), [
                    'password' => 'required|min:6|confirmed',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'errors' => $validator->errors(),
                    ], 422);
                }

                $user = User::where('email', $email)->first();

                if (! $user) {
                    return response()->json([
                        'status'  => 'ERR',
                        'message' => 'User not found.',
                    ], 400);
                }

                $password = bcrypt($post->password);

                $user->update([
                    'password'    => $password,
                    'passwordold' => $password,
                ]);

                session()->forget([
                    'reset_password_otp',
                    'reset_password_email',
                    'reset_password_otp_time',
                    'reset_password_verified',
                ]);

                return response()->json([
                    'status'  => 'TXN',
                    'message' => 'Password reset successfully',
                ], 200);
            }

            return response()->json([
                'status'  => 'ERR',
                'message' => 'Invalid request type.',
            ], 400);

        } catch (Exception $e) {

            Log::error('Password Reset Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'status'  => 'failed',
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    public function userProfile(){
        try{
            $user = Auth::user();
            if(!$user){
                return ResponseHelper::failed("User Not Found");
            }
            $data['user'] = $user;
            return view('portal.setting.profile',$data);
        }catch(Exception $e){
            return ResponseHelper::failed($e->getMessage());
        }
    }

    // public function resetPassword(Request $post){
    //     try{
    //         $rules = [
    //         'type'   => 'required',
    //         'email' => 'required',
    //     ];

    //     $validator = Validator::make($post->all(), $rules);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     $user          = User::where('email', $post->email)->first();
    //     $company       = Company::where('id', $user->clinic_id)->first();
    //     $otprequired   = GerenalSetting::where('type', 'loginotp')->first();
    //     $sendname = env('MAIL_USERNAME');
    //     $sendmail = env('MAIL_FROM_NAME');

    //     if ($post->type == "request") {
    //         $user = User::where('email', $post->email)->first();

    //         if ($user) {
    //             if(!empty($post->has('otp'))){
    //                 $user = User::where('email', $post->email)->first();
    //             }elseif(!empty($post->has('otp')) && !empty($post->has('verfiy'))){
    //                 dd($post->all());
    //             }else{
    //                 $otp = rand(111111, 999999);

    //                 try {
    //                     $mail = CommonHelper::mail('portal.mail.forgetpassword',["otp" => $otp,"name" => $user->name,"subhead" => "Reset Password","clinicname" => $sendname,"clinicemail"=> $sendmail,"clinicno"   => $company->phone_no],$user->email,$user->name,$sendname,$sendmail,"Reset Password");
    //                 } catch (Throwable $e) {
    //                     Log::error('OTP Mail Error', [
    //                         'message' => $e->getMessage(),
    //                     ]);
    //                     $mail = "fail";
    //                 }

    //                 if ($mail == "success") {
    //                     return response()->json(['status' => 'otpsent', 'message' => "Password reset token sent successfully"], 200);
    //                 } else {
    //                     return response()->json(['status' => 'Something went wrong2'], 400);
    //                 }
    //             }

    //         } else {
    //             return response()->json(['status' => 'ERR', 'message' => "You aren't registered with us"], 400);
    //         }
    //     } else {
    //         $user = User::where('email', $post->email)->get();
    //         if ($user->count() == 1) {
    //             $update = User::where('email', $post->email)->update(['password' => bcrypt($post->password), 'passwordold' => bcrypt($post->password)]);
    //             if ($update) {
    //                 return response()->json(['status' => "TXN", 'message' => "Password reset successfully"], 200);
    //             } else {
    //                 return response()->json(['status' => 'ERR', 'message' => "Something went wrong"], 400);
    //             }
    //         } else {
    //             return response()->json(['status' => 'ERR', 'message' => "Please enter valid token"], 400);
    //         }
    //     }
    //     }catch(Exception $e){
    //         return response()->json(['status' => 'failed','message' > $e->getMessage(),'line' => $e->getLine()]);
    //     }
    // }
    // public function
    // public function{return 'portal.home';}
    // function public dashboard()view()logout(Request $post) {

    // }

    // public function
    // {return 'portal.mail.loginotp';}public function
    // {return 'portal.auth.forgetpassword';}public function
    // {return 'portal.auth.resetpassword';}public function
    // {return 'portal.404';}public function
    // {return 'portal.500';}
}
