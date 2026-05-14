<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role;

        // If the user role doesn't match the required role
        if ($userRole !== $role) {
            // Special case: Staff can access some admin-intended resource routes (index/create/store)
            // but we want to specifically block edit/update/destroy and Reports.
            
            if ($userRole === 'staff') {
                $restrictedActions = ['edit', 'update', 'destroy'];
                $currentAction = $request->route()->getActionMethod();
                
                if (in_array($currentAction, $restrictedActions) || $request->is('reports*')) {
                    return redirect()->route('dashboard')->with('error', 'Unauthorized: Staff can only view and add records.');
                }
            } else {
                // Other roles (if any) are blocked
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }
        }

        return $next($request);
    }
}
