<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\SiteSetting;

class AboutController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::where('key', SiteSetting::ABOUT)->with('editor')->first();

        return view('admin.about', [
            'about' => SiteSetting::about(),
            'setting' => $setting,
        ]);
    }

    public function update(UpdateAboutRequest $request)
    {
        SiteSetting::saveAbout($request->validated(), $request->user()->id);

        return redirect()->route('admin.about.edit')->with('success', 'Збережено. Сторінку «Про мене» оновлено.');
    }
}
