<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Models\Setting;

final class SettingsController
{
    public function indexPage(Request $request): void
    {
        Response::view('settings/index', [
            'pageTitle'  => 'Cài đặt',
            'activeMenu' => 'settings',
            'settings'   => Setting::all(),
        ]);
    }

    public function apiIndex(Request $request): void
    {
        Response::ok(
            Setting::all()
        );
    }

    public function apiSave(Request $request): void
    {
        $allowedKeys = [
            // ================= SHOP =================
            'shop_name',
            'shop_address',
            'shop_phone',
            'shop_email',
            'shop_tax_code',
            'shop_logo',

            // ================= COMPANY / CUSTOMER PAGES =================
            'company_description',
            'company_address',
            'company_phone',
            'company_email',
            'company_zalo',
            'company_map_url',
            'company_map_embed',
            'company_working_hours',
            'company_facebook',
            'company_instagram',

            // ================= INVOICE =================
            'invoice_footer',
            'invoice_paper_size',
            'currency_symbol',

            // ================= BANK TRANSFER / POS =================
            'bank_name',
            'bank_bin',
            'bank_account_number',
            'bank_account_name',
            'bank_transfer_note_prefix',
        ];

        $data = [];

        foreach ($allowedKeys as $key) {
            if ($request->input($key) === null) {
                continue;
            }

            $data[$key] = clean_str(
                $request->input($key)
            );
        }

        /*
         * Upload logo.
         */
        $logo = $request->file('logo');

        if (
            $logo
            && ($logo['error'] ?? UPLOAD_ERR_NO_FILE)
                !== UPLOAD_ERR_NO_FILE
        ) {
            $config = Config::all();

            $error = validate_upload(
                $logo,
                $config['upload']['max_size_mb']
            );

            if ($error) {
                Response::validationError([
                    'logo' => [$error],
                ]);
                return;
            }

            $data['shop_logo'] = store_upload(
                $logo,
                $config['upload']['path'],
                $config['upload']['public_url']
            );
        }

        Setting::setMany($data);

        Response::ok(
            Setting::all(),
            'Đã lưu cài đặt'
        );
    }
}