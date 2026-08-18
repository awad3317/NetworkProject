<?php

namespace App\Http\Controllers\API\Auth;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Services\Evolution\OTPService;
use Exception;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserAuthController extends Controller
{
    public function __construct(private UserRepository $userRepository, private OtpService $otpService)
    {
        //
    }
    public function export() 
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
    
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'     => 'required|string|max:255',
                'phone'    => 'required|string|unique:users,phone',
                'password' => 'required|string|min:8|confirmed',
            ]);
            if ($validator->fails()) {
                return ApiResponseClass::sendValidationError('فشل التحقق من صحة البيانات', $validator->errors());
            }
            DB::beginTransaction();
            $userData = [
                'name'     => $request->name,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
            ];
            $user = $this->userRepository->store($userData);
            $otp = $this->otpService->generateOTP($userData['phone'], 'account_creation');
            $this->otpService->sendOtp($user->phone, $otp);
            DB::commit();
            $data = [
                'user'  => $user,
            ];

            return ApiResponseClass::sendResponse($data, 'تم تسجيل الحساب بنجاح. يرجى مراجعة الواتساب لإدخال كود التفعيل.', 201);
        } catch (Exception $e) { 
            return ApiResponseClass::rollback($e, 'حدث خطأ غير متوقع أثناء تسجيل الحساب');
        }
    }
  
    /**
     * تسجيل الدخول مع التحقق من حالة تفعيل رقم الهاتف
     */
    public function login(Request $request)
    {
        try {
            // 1. التحقق من صحة المدخلات
            $validator = Validator::make($request->all(), [
                'phone'    => 'required|string',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ApiResponseClass::sendValidationError('فشل التحقق من صحة البيانات', $validator->errors());
            }

            // 2. البحث عن المستخدم عبر الـ Repository
            $user = $this->userRepository->findByPhone($request->phone);


            if (!$user || !Hash::check($request->password, $user->password)) {
                return ApiResponseClass::sendError('رقم الهاتف أو كلمة المرور غير صحيحة', [], 401);
            }
            if (is_null($user->phone_verified_at)) {
                return ApiResponseClass::sendResponse([
                    'user'         => $user,
                    'token'        => null, 
                    'token_type'   => null,
                    'otp_required' => true 
                ], 'يرجى تفعيل رقم الهاتف أولاً لإكمال عملية الدخول', 403);
            }
            $token = $user->createToken('user_auth_token')->plainTextToken;
            return ApiResponseClass::sendResponse([
                'user'         => $user,
                'token'        => $token,
                'token_type'   => 'Bearer',
                'otp_required' => false 
            ], 'تم تسجيل الدخول بنجاح');

        } catch (Exception $e) {
            Log::error('Login Exception: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return ApiResponseClass::sendError('حدث خطأ غير متوقع أثناء عملية تسجيل الدخول', [$e->getMessage()], 500);
        }
    }
    public function logout(Request $request)
    {
    
    }
    
}
