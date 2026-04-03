<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

final class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function profile(): View
    {
        return view('admin.profile');
    }

    public function blank(): View
    {
        return view('admin.blank');
    }

    public function buttons(): View
    {
        return view('admin.buttons');
    }

    public function forms(): View
    {
        return view('admin.forms');
    }

    public function cards(): View
    {
        return view('admin.cards');
    }

    public function typography(): View
    {
        return view('admin.typography');
    }

    public function icons(): View
    {
        return view('admin.icons');
    }

    public function charts(): View
    {
        return view('admin.charts');
    }

    public function maps(): View
    {
        return view('admin.maps');
    }
}
