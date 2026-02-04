<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        $users = User::all();
        $settings = [
            'system_name' => config('app.name', 'Barangay Health System'),
            'barangay_name' => 'Barangay Health Center',
            'low_stock_threshold' => 20,
        ];
        
        return view('settings.index', compact('users', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'barangay_name' => 'required|string|max:255',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        // Update settings in database or config
        // For now, we'll just show a success message
        // In production, save to database or config file

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}