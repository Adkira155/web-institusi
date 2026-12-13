<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlaceholderController extends Controller
{
    public function __invoke(Request $request): View
    {
        $module = (string) $request->route('module');

        return view('admin.placeholder', [
            'module' => $module,
            'title' => (string) $request->route('label', Str::headline($module)),
        ]);
    }
}
