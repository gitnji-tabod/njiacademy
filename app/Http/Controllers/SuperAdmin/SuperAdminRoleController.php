<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\View\View;

class SuperAdminRoleController extends Controller
{
    public function index(): View
    {
        return view('pages.super-admin.roles.index', [
            'roles' => Role::query()
                ->with(['group:id,key,name', 'permissions:id,key,name'])
                ->withCount(['platformAssignments', 'institutionAssignments'])
                ->orderBy('scope')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
