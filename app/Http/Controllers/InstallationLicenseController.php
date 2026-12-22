<?php

namespace App\Http\Controllers;

use App\services\InstallationLicense;
use Illuminate\Http\Request;
use Throwable;

class InstallationLicenseController extends Controller
{
    public function show(InstallationLicense $license)
    {
        if ($license->active()) return redirect('/');
        return view('install.license');
    }

    public function activate(Request $request, InstallationLicense $license)
    {
        if ($license->active()) return redirect('/');
        $data = $request->validate(['purchase_code' => ['required', 'string', 'max:255', 'regex:/^[^\r\n]+$/']]);
        try {
            $result = $license->activate(trim($data['purchase_code']));
            if ($result['error']) return back()->withErrors(['purchase_code' => $result['message']]);
            return redirect('/');
        } catch (Throwable $e) {
            return back()->withErrors(['purchase_code' => 'The license could not be verified or saved. Check your configuration and try again.']);
        }
    }
}
