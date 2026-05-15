<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if ($user) {
            $sessionBranchId = $request->session()->get('current_branch_id');

            if (! $sessionBranchId) {
                $branch = $user->defaultBranch();
                if ($branch) {
                    $request->session()->put('current_branch_id', $branch->id);
                }
            }
        }

        return $next($request);
    }
}
