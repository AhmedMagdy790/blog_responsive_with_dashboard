<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Helpers\CMail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\UserStatus;

class AuthController extends Controller
{
    public function showLoginForm() {
        $data = [
            'title' => 'Login'
        ];

        return view('back.auth.login');
    }

    public function loginHandler(Request $request) {
        $login_id = $request->login_id;
        $password = $request->password;
        $remember = $request->has('remember');

        $filedType = filter_var($login_id, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if($filedType == 'email'){
            $request->validate([
                'login_id' => ['required', 'email'],
                'password' => ['required', 'min:5']
            ], [
                'login_id.required' => 'Enter your email or username',
                'login_id.email' => 'Invalid email address',
                'login_id.exists' => 'No account found for this email'
            ]);

        }else {

            $request->validate([
                'login_id' => ['required'],
                'password' => ['required', 'min:5']
            ], [
                'login_id.required' => 'Enter your email or username',
                'login_id.exists' => 'No account found for this username'
            ]);

            
        }

        $creds = array (
            $filedType => $request->login_id,
            'password' => $request->password
        );


        if (Auth::attempt($creds, $request->filled('remember'))) {
                
            if(auth()->user()->status == UserStatus::Inactive ) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login')->with('error', 'Your account is current inactive. Please acontact suport at (support@) for further assistance');

            }
            
            // Check if account is in Pending mode
            if(auth()->user()->status == UserStatus::Pending) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                return redirect()->route('admin.login')->with('error', 'Your account is currently pending approval. Please acontact suport at (support@) for further assistance');
            }


            return redirect()->route('admin.dashboard');
        }else {
           
            return redirect()->route('admin.login')->withInput()->with('error', 'Incorrect data');
        }
    }

     public function showForgotForm() {
        $data = [
            'title' => 'Forgot'
        ];

        return view('back.auth.forgot-password');
    }

    public function forgotHandler(Request $request) {

        
        $request->validate([
            'email' => ['required', 'email']
        ], [
            'login_id.required' => 'Enter your email ',
            'login_id.email' => 'Invalid email address',
        ]);
        
        $email = $request->email;
        
        $mailConfig = [
            'recipient_address' => $email,
            'recipient_name' => 'ahmed',
            'from_address' => config('services.mail.from_address'),
            'from_name' => config('services.mail.from_name'),
            'subject' => 'Reset Password',
            'body' => '<h1>ForGot password</h1>'
        ];

        // Send Mail
        CMail::send($mailConfig);


        // // Get User Details
        $user = User::where('email', $email)->first();

        if(!$user){
            return redirect()->route('admin.forgot')->with('success', 'We Have emailed your password reset link'); 

        }

        // // Generate Token
        $token = base64_encode(Str::random(64));

        // // Check if there is an existing token
        $oldToken = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->first();
            
        if($oldToken){
            // Update existing token
            DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->update([
                'token'=>$token,
                'created_at'=>Carbon::now()
            ]);
        }else {

            // Add new reset password token
            DB::table('password_reset_tokens')->insert([
                'email'=>$email,
                'token'=> $token,
                'created_at'=>Carbon::now()
            ]);
        }



        // // Create clickable action link
        $actionLink = route('admin.reset_password_form', ['token'=>$token]);

        $data = array(
            'actionlink' => $actionLink,
            'user' =>$user,
            'name' => config('services.mail.from_name')
        );

        $mail_body = view('back.email-templates.forgot-template', $data)->render();

        $mailConfig = [
            'recipient_address' => $user->email,
            'recipient_name' => $user->name,
            'from_address' => config('services.mail.from_address'),
            'from_name' => config('services.mail.from_name'),
            'subject' => 'Reset Password',
            'body' => $mail_body
        ];

        if(CMail::send($mailConfig))  {
            return redirect()->route('admin.forgot')->with('success', 'We Have emailed your password reset link'); 
        }else {
            return redirect()->route('admin.forgot')->with('fail', 'Something went wrong. Reseting password link not sent. Try again later');
        }
       
    }

    public function showResetPasswordForm(Request $request, $token = null) {
        // Check if this token is exists
        $isTokenExists = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        if(!$isTokenExists) {
            return redirect()->route('admin.forgot')->with('error', 'Invalid token. Request another reset password link.');
        }else {
            // Check if Token is not expired
            $diffMins = Carbon::createFromFormat('Y-m-d H:i:s', $isTokenExists->created_at)
            ->diffInMinutes(Carbon::now());

            if($diffMins > 15) {
                return redirect()->route('admin.forgot')->with('fail', 'The password reset link you clicked has expired. Please request a new link');
            }
            $data = [
                "title" => 'Reset Password',
                'token' => $token
            ];
    
            return view('back.auth.reset-password', $data);
        }  

    }

    public function resetPasswordHandler(Request $request) {
         
        // Validate The form
        $request->validate([
            'new_password'=>'required|min:5|required_with:new_password_confirmation|same:new_password_confirmation',
            'new_password_confirmation'=> 'required'
        ]);


         $dbToken = DB::table('password_reset_tokens')
            ->where('token', $request->token)
            ->first();
            
        // Check User 
        $user = User::where('email', $dbToken->email)->first();
        if(!$user){
            return redirect()->route('admin.login')->with('error', 'User is not exists');
        }


        // Update Password
        $updatePassword = User::where('email', $user->email)->update([
            'password' => Hash::make($request->new_password)
        ]);

        // // Send notification email to this user email address
        // $data = array(
        //     'user' => $user
        // );

        // $mail_body = view('email-templates.password-changes-template', $data)->render();

        //     $mailConfig = [
        //     'recipient_address' => $user->email,
        //     'recipient_name' => $user->name,
        //     'from_address' => config('services.mail.from_address'),
        //     'from_name' => config('services.mail.from_name'),
        //     'subject' => 'update Password',
        //     'body' => $mail_body
        // ];

        // CMail::send($mailConfig);
        if($updatePassword)  {
            DB::table('password_reset_tokens')->where([
                'email'=>$dbToken->email,
                'token'=>$dbToken->token
            ])->delete();
            return redirect()->route('admin.login')->with('success', 'Done!, Your password has been changed successfully. Use your new password for login into system'); 
        }else {
            return redirect()->route('admin.forgot')->with('error', 'Something went wrong. Reseting password link not sent. Try again later');
        }
    }


    public function showRegisterForm() {
         $data = [
            'title' => 'Register'
        ];

        return view('admin.auth.register');
    }

    public function register(Request $request) {
        $data = $request->valdate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed'
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'تم تسجيل الخروج بنجاح');
    }


    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
