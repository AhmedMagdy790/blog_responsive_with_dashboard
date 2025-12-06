<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralSettings;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GeneralSettingsController extends Controller
{
    public function settingsSite() {
        $data = [
            'titlePage' => 'GeneralSetting',
            'setting' => $setting = GeneralSettings::first()
        ];

        // dd($setting->site_meta_key);

        return view('back.general-settings', $data);
    }

    public function settingsSiteHandller(Request $request) {

        $request->validate([
            'site_title' => 'required|string|max:255',
            'site_email' => 'nullable|email',
             'site_phone' => [
                    'nullable',
                    'string',
                    'max:11',
                    // Apply the specific regex rule
                    'regex:/^0(10|11|12|15)[0-9]{8}$/',
                ],
            'site_meta_keywords' => 'nullable',
            'site_meta_description' => 'nullable',
        ],[
            'site_phone.regex' => 'The phone number must be an 11-digit Egyptian number starting with 010, 011, 012, or 015.'
        ]);
        //  	 	site_logo 	site_favicon 
        $setting = GeneralSettings::first();

        if($setting){
            $result = $setting->update([
                'site_title' => $request->site_title,
                'site_email' => $request->site_email,
                'site_phone' => $request->site_phone,
                'site_meta_keywords' => $request->site_meta_keywords,
                'site_meta_description' => $request->site_meta_description,
            ]);
        }else {
            $result = GeneralSettings::create([
                'site_title' => $request->site_title,
                'site_email' => $request->site_email,
                'site_phone' => $request->site_phone,
                'site_meta_keywords' => $request->site_meta_keywords,
                'site_meta_description' => $request->site_meta_description,
            ]);
        }

        if($result)  {
            return response()->json(['status' => 'success', 'message' => 'Done!, Your settings has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
        }
    }

    public function uploadImageHandller(Request $request) {

        $result = false;
        $linkImage = '';

        if($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $file = $request->file('site_logo');

            $filename = 'SITE_LOGO_' . time() . '.' .$file->getClientOriginalExtension();

            $path = $file->move(public_path('images/dashboard'), $filename);

            $linkImage = asset('images/dashboard/'.$filename);

            $setting = GeneralSettings::first();

            if($setting){
                $old =  public_path('images/dashboard/'.$setting->site_logo);

                $result = $setting->update([
                    'site_logo' => $filename
                ]);

                // Delete Old image
                if($result && file_exists($old)) {
                    $ext = pathinfo($old, PATHINFO_EXTENSION);
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    
                    if(in_array(strtolower(trim($ext)), $allowed)) {
                        unlink($old);
                    }
                }

            }else {
                $result = GeneralSettings::create([
                    'site_logo' => $filename
                ]);
            }

            
            
        }


        if($result)  {
            return response()->json(['image' => $linkImage, 'status' => 'success', 'message' => 'Done!, Your site logo has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
        }
    }

    public function deleteImageHandller(Request  $request) {
            dd($request->getContent());
         if($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $file = $request->file('site_logo');

            $filename = 'SITE_LOGO_' . time() . '.' .$file->getClientOriginalExtension();

            $path = $file->move(public_path('images/dashboard'), $filename);

            $linkImage = asset('images/dashboard/'.$filename);

            $setting = GeneralSettings::first();

            if($setting){
                $old =  public_path('images/dashboard/'.$setting->site_logo);

                $result = $setting->update([
                    'site_logo' => $filename
                ]);

                // Delete Old image
                if($result && file_exists($old)) {
                    $ext = pathinfo($old, PATHINFO_EXTENSION);
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

                    if(in_array(strtolower($ext), $allowed)) {
                        unlink($old);
                    }
                }

            }else {
                $result = GeneralSettings::create([
                    'site_logo' => $filename
                ]);
            }

            
            
        }


        if($result)  {
            return response()->json(['image' => $linkImage, 'status' => 'success', 'message' => 'Done!, Your site logo has been updated successfully.']); 
            
        }else {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
        }

    }
}
