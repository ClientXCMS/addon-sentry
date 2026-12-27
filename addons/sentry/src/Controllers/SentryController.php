<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */

namespace App\Addons\Sentry\Controllers;

use App\Helpers\EnvEditor;
use App\Models\Admin\Permission;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SentryController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        staff_aborts_permission(Permission::MANAGE_EXTENSIONS);

        return view('sentry_admin::index');
    }

    public function store(Request $request)
    {
        staff_aborts_permission(Permission::MANAGE_EXTENSIONS);

        app(ExceptionHandler::class)->dontFlash('dsn');
        $validated = $request->validate([
            'dsn' => [Rule::requiredIf(blank(config('sentry.dsn'))), 'nullable', 'url', 'string'],
            'traces_sample_rate' => 'required|numeric',
            'profiles_sample_rate' => 'required|numeric',
            'environment' => 'nullable|string',
        ]);
        // An empty DSN keeps the saved one.
        EnvEditor::updateEnv(array_filter(['SENTRY_LARAVEL_DSN' => $validated['dsn'] ?? null]) + [
            'SENTRY_TRACES_SAMPLE_RATE' => $validated['traces_sample_rate'],
            'SENTRY_PROFILES_SAMPLE_RATE' => $validated['profiles_sample_rate'],
            'SENTRY_ENVIRONMENT' => $validated['environment'],
        ]);

        return redirect()->back()->with('success', __('sentry::admin.saved'));
    }
}
