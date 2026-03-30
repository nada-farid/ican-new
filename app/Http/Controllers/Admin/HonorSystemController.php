<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HonorSystem;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HonorSystemController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('honor_system_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor-system.index');
    }

    public function create()
    {
        abort_if(Gate::denies('honor_system_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor-system.create');
    }

    public function edit(HonorSystem $honorSystem)
    {
        abort_if(Gate::denies('honor_system_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor-system.edit', compact('honorSystem'));
    }

    public function show(HonorSystem $honorSystem)
    {
        abort_if(Gate::denies('honor_system_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor-system.show', compact('honorSystem'));
    }
}
