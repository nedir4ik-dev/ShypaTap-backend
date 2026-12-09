<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'system_name' => ['required', 'string', 'max:100'],
            'timezone' => ['required', 'timezone'],
            'currency' => ['required', 'string', 'size:3'],
            'cancellation_hours' => ['required', 'integer', 'min:0', 'max:168'],
            'default_slot_duration' => ['required', 'integer', 'min:5', 'max:240'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'maintenance_mode' => ['nullable', 'boolean'],
            'ai_enabled' => ['nullable', 'boolean'],
            'ai_daily_limit' => ['required', 'integer', 'min:1', 'max:100'],
            'ai_model' => ['required', 'string', 'max:160', 'regex:/^(openrouter\/free|[a-zA-Z0-9_.-]+\/[a-zA-Z0-9_.-]+:free)$/'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value]);
        }

        return back()->with('success', 'Ulgam sazlamalary saklandy.');
    }
}
