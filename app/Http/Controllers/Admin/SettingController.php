<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            // Profil Koperasi
            'coop_name' => AppSetting::get('coop_name', 'KSP Timor-Leste'),
            'coop_legal_number' => AppSetting::get('coop_legal_number', 'REG-TL-2024/0018'),
            'coop_address' => AppSetting::get('coop_address', 'Avenida Nicolau Lobato, Comoro, Dili, Timor-Leste'),
            'coop_phone' => AppSetting::get('coop_phone', '+670 7723 4567'),
            'coop_email' => AppSetting::get('coop_email', 'info@koperativa-tl.org'),
            'coop_chairman' => AppSetting::get('coop_chairman', 'Presidente Kooperativa'),
            'coop_logo' => AppSetting::get('coop_logo'),
            'coop_favicon' => AppSetting::get('coop_favicon'),

            // Format Mata Uang
            'currency_code' => AppSetting::get('currency_code', 'USD'),
            'currency_symbol' => AppSetting::get('currency_symbol', '$'),
            'currency_position' => AppSetting::get('currency_position', 'before'),
            'currency_decimal_digits' => AppSetting::get('currency_decimal_digits', 2),
            'currency_decimal_separator' => AppSetting::get('currency_decimal_separator', '.'),
            'currency_thousand_separator' => AppSetting::get('currency_thousand_separator', ','),

            // Tahun Buku
            'active_fiscal_year' => AppSetting::get('active_fiscal_year', (int) date('Y')),

            // Parameter KSP
            'default_reserve_fund_percent' => AppSetting::get('default_reserve_fund_percent', 30),
            'default_saving_shu_percent' => AppSetting::get('default_saving_shu_percent', 40),
            'default_loan_shu_percent' => AppSetting::get('default_loan_shu_percent', 30),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coop_name' => 'required|string|max:255',
            'coop_legal_number' => 'nullable|string|max:100',
            'coop_address' => 'required|string',
            'coop_phone' => 'required|string|max:50',
            'coop_email' => 'required|email|max:100',
            'coop_chairman' => 'nullable|string|max:150',

            'currency_code' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:10',
            'currency_position' => 'required|in:before,after',
            'currency_decimal_digits' => 'required|integer|min:0|max:4',
            'currency_decimal_separator' => 'required|string|max:2',
            'currency_thousand_separator' => 'nullable|string|max:2',

            'active_fiscal_year' => 'required|integer|min:2000|max:2099',

            'default_reserve_fund_percent' => 'required|numeric|min:0|max:100',
            'default_saving_shu_percent' => 'required|numeric|min:0|max:100',
            'default_loan_shu_percent' => 'required|numeric|min:0|max:100',

            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|file|mimes:ico,png,jpg,svg|max:1024',
            'remove_logo' => 'nullable|boolean',
            'remove_favicon' => 'nullable|boolean',
        ]);

        // Handle Logo Upload or Removal
        if ($request->boolean('remove_logo')) {
            AppSetting::set('coop_logo', null, 'profile', 'string', 'Logo Kooperativa');
        } elseif ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('settings', 'public');
            AppSetting::set('coop_logo', $logoPath, 'profile', 'string', 'Logo Kooperativa');
        }

        // Handle Favicon Upload or Removal
        if ($request->boolean('remove_favicon')) {
            AppSetting::set('coop_favicon', null, 'profile', 'string', 'Favicon Kooperativa');
        } elseif ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('settings', 'public');
            AppSetting::set('coop_favicon', $faviconPath, 'profile', 'string', 'Favicon Kooperativa');
        }

        unset($validated['logo'], $validated['favicon'], $validated['remove_logo'], $validated['remove_favicon']);

        foreach ($validated as $key => $val) {
            $group = str_starts_with($key, 'coop_') ? 'profile' : (str_starts_with($key, 'currency_') ? 'currency' : 'ksp');
            $type = is_numeric($val) ? (is_int($val) ? 'integer' : 'float') : 'string';
            AppSetting::set($key, $val, $group, $type);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Konfigurasaun sistema no moeda atualiza ho susesu!');
    }
}
