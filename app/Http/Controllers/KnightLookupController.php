<?php

namespace App\Http\Controllers;

use App\Models\Knight;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KnightLookupController extends Controller
{
    public function index(Request $request): View
    {
        $name = trim((string) $request->query('name', ''));
        $knights = collect();

        if ($name !== '') {
            $knights = Knight::query()
                ->with([
                    'mosque',
                    'attendances' => function ($query) {
                        $query->orderByDesc('attended_date')->orderByDesc('id');
                    },
                ])
                ->where('full_name', 'like', '%' . $name . '%')
                ->orderBy('full_name')
                ->get();
        }

        return view('knights.lookup', [
            'name' => $name,
            'knights' => $knights,
        ]);
    }
}