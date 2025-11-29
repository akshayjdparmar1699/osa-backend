<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index()
    {
        $this->authorize('activity-list');

        $activities = Activity::with('causer')
            ->orderByDesc('id')
            ->simplePaginate(session('pagination_value') ?? config('constants.pagination_value'));


        return view('admin.activity.index', compact('activities'));
    }
}
