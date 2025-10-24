<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserModel;

class CheckAdminController extends Controller
{
        // public function login(Request $request)
        // {
        // $user = [
        // 'email'=> $request->input('email'),
        // 'password'=> $request->input('password')
        // ];
        // $check = UserModel::where('email', $user['email'])->exists();

        // $check_ad = DB::select("SELECT iduser FROM users where email = ? and password = ? LIMIT 1", [$user->email, $user->password]);
        // if(count($check)>0){
        //     if(count(check_ad)>0){
        //         return redirect('/admin');
        //     }
        // }

    public function login(Request $request)
    {
        // Lấy dữ liệu từ form
        $user = [
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ];

        // Kiểm tra xem email có tồn tại không
        $checkEmail = User::where('email', $user['email'])->exists();

        if (!$checkEmail) {
            return back()->with('error', 'Email không tồn tại!');
        }

        // Kiểm tra email và password trùng khớp
        $checkUser = DB::select(
            "SELECT iduser FROM users WHERE email = ? AND password = ? LIMIT 1",
            [$user['email'], $user['password']]
        );

        // Nếu tồn tại tài khoản hợp lệ
        if (count($checkUser) > 0) {
            // Đăng nhập thành công
            $request->session()->put('user', $user['email']); // lưu session
            return redirect('/ad')->with('success', 'Đăng nhập thành công!');
        } else {
            return back()->with('error', 'Sai mật khẩu!');
        }
    }
    
}