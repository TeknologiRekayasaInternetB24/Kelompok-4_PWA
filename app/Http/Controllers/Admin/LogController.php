<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function __invoke(Request $request, AuditService $audit): View
    {
        $this->authorize('viewLog', User::class);
        $filter = $request->only(['aksi']);

        return view('admin.log.index', ['log' => $audit->paginate($filter), 'filter' => $filter]);
    }
}
