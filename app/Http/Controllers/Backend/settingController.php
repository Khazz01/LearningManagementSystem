<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SMTPsettings;
use App\Models\SiteSettings;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Carbon\Carbon;

class settingController extends Controller
{
    //
    public function smtpSettingView(){
        $smtp = SMTPsettings::first();
        return view('admin.Backend.setting.smtpSettings', compact('smtp'));
    }

    public function updateSmtpSettings(Request $request, $id){
        $smtpUpdate = SMTPsettings::find($id)->update([
            'mailer' => $request->mailer,
            'host' => $request->host,
            'port' => $request->port,
            'username' => $request->username,
            'password' => $request->password,
            'encryption' => $request->encryption,
            'from_address' => $request->from_address,
            'created_at' => Carbon::now(),
        ]);

         $notification = array(
            'message' => 'SMTPsettings Updated Successfuly',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

      public function SiteSettingsView(){
        $siteSettings = SiteSettings::first();
        return view('admin.Backend.setting.site_settings', compact('siteSettings'));
    }

   public function UpdateSiteSettings(Request $request) {
    // 1. Get the existing settings record (usually ID 1)
    // If it doesn't exist, it creates a fresh instance in memory
    $data = SiteSettings::first() ?: new SiteSettings;

    // 2. Handle Logo Upload
    if ($request->hasFile('logo')) {
        $logo = $request->file('logo');
        
        // Delete old file if it exists
        if ($data->logo && file_exists(public_path('upload/logo/' . $data->logo))) {
            unlink(public_path('upload/logo/' . $data->logo));
        }

        $filename = $logo->hashName();
        $image = ImageManager::imagick()->read( $logo);
        $image->resize(140, 41)->save(public_path('upload/logo/'. $filename));
        $save_url = 'upload/logo/'.$filename;
        
        // Assign the new filename to the object
        $data->logo = $save_url;
    }

    // 3. Assign other fields directly to the object
    $data->phone     = $request->phone;
    $data->email     = $request->email;
    $data->address   = $request->address;
    $data->facebook  = $request->facebook;
    $data->X         = $request->twitter; // Assuming column name is 'X'
    $data->instagram = $request->instagram;
    $data->copyright = $request->copyright;

    // 4. Save the record
    // Laravel handles the logic: if it exists, it updates; if not, it inserts.
    $data->save();

    $notification = [
        'message' => 'Website settings Updated Successfully',
        'alert-type' => 'success'
    ];

    return redirect()->back()->with($notification);
}  
}
