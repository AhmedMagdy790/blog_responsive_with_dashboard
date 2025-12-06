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
use App\Models\UserSocialLinks;
use App\Models\User;


class AdminController extends Controller
{
    public function index(Request $request) {
        $data = [
            'title' => 'Dashboard'
        ];

        return view('back.dashboard', $data);
    }

    public function profileView() {
     
        $data = [
            'title' => 'Prfile',
            'user' => User::findOrFail(Auth::user()->id),
            'social_links' => User::findOrFail(Auth::user()->id)->socialLinks,
        ];


        return view('back.profile', $data);
    }


    public function updatePasswordUser(Request $request) {
         
        // Validate The form
        $request->validate([
            'current_password' => 'required|min:5',
            'new_password'=>'required|min:5|required_with:new_password_confirmation|same:new_password_confirmation',
            'new_password_confirmation'=> 'required'
        ]);

            
        $user = Auth::user();

        
        // Check old password
        if(!Hash::check($request->current_password, $user->password)) {
           
            $data = [
                'errors' => [
                    'current_password' => ["Your password don't match."]
                ] 
            ];
            return response()->json($data); 
        }

        // Update Password
        $updatePassword = $user->update([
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
            return response()->json(['status' => 'success', 'message' => 'Done!, Your password has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Reseting password link not sent. Try again later']);
        }
    }

    public function personalDetails(Request $request) {
        $user = User::findOrFail(Auth::user()->id);

        $request->validate([
            'name' => 'required|string|min:3|max:50|regex:/^[A-Za-z\s]+$/',
            'username' => 'required|min:3|max:255|string|regex:/^[a-zA-Z0-9_]+$/|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'bio' => 'nullable|string|min:10|max:500'
        ]);

        $update = $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'bio' => $request->bio,
        ]);


        if($update)  {
            return response()->json(['status' => 'success', 'message' => 'Done!, Your personal Details has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
        }
    }

    public function socialLinksUser(Request $request) {
        $user = User::findOrFail(Auth::user()->id);

        $request->validate([
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'x_com_url' => 'nullable|url',
            'github_url' => 'nullable|url',

        ]);

        if($user->socialLinks) {
            $update = $user->socialLinks()->update([
                'facebook_url' => $request->facebook_url,
                'instagram_url' => $request->instagram_url,
                'youtube_url' => $request->youtube_url,
                'linkedin_url' => $request->linkedin_url,
                'x_com_url' => $request->x_com_url,
                'github_url' => $request->github_url,
            ]);
        }else {
            $update = $user->socialLinks()->create([
                'facebook_url' => $request->facebook_url,
                'instagram_url' => $request->instagram_url,
                'youtube_url' => $request->youtube_url,
                'linkedin_url' => $request->linkedin_url,
                'x_com_url' => $request->x_com_url,
                'github_url' => $request->github_url,
            ]);
        }

        if($update)  {
            return response()->json(['status' => 'success', 'message' => 'Done!, Your personal Details has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
        }
    }
        
}
