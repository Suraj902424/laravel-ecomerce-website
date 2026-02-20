<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    /**
     * Settings Page Show Karein
     */
    public function index()
    {
        // Pehli row uthayein, agar nahi hai toh null pass hoga
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    /**
     * Settings Update ya Create Karein
     */
    public function update(Request $request)
    {
        // 1. Check karein ki setting exist karti hai ya nayi banani hai
        $setting = Setting::first() ?? new Setting();

        // 2. Logo Handling (Update hone par purani file delete hogi)
        if ($request->hasFile('logo')) {
            $this->removeOldImage($setting->logo);
            
            $file = $request->file('logo');
            $logoName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $logoName);
            $setting->logo = $logoName;
        }

        // 3. About Image Handling
        if ($request->hasFile('about_image')) {
            $this->removeOldImage($setting->about_image);

            $file = $request->file('about_image');
            $aboutName = 'about_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $aboutName);
            $setting->about_image = $aboutName;
        }

        // 4. Sabhi Text Fields ko ek sath Fill karein
        // fill() method unhi fields ko uthayega jo Model ke $fillable array mein hain
        $setting->fill($request->except(['logo', 'about_image']));
        
        // 5. Database mein save karein
        $setting->save();

        // 6. Success message ke sath back bhejien
        return back()->with('success', 'Website settings have been updated successfully!');
    }

    /**
     * Private Function: Purani images ko folder se delete karne ke liye
     */
    private function removeOldImage($fileName)
    {
        if (!empty($fileName)) {
            $path = public_path('uploads/settings/' . $fileName);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}