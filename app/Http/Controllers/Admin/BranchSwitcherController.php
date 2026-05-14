<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchSwitcherController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate(['branch_id' => 'required|integer']);

        $user = $request->user();
        if ($user && $user->branches()->where('branches.id', $request->branch_id)->exists()) {
            $request->session()->put('current_branch_id', (int) $request->branch_id);
            flash()->success(__('admin.updated_successfully'));
        }

        return back();
    }
}
