<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Honor;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HonorController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('honor_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor.index');
    }

    public function create()
    {
        abort_if(Gate::denies('honor_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor.create');
    }

    public function edit(Honor $honor)
    {
        abort_if(Gate::denies('honor_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor.edit', compact('honor'));
    }

    public function show(Honor $honor)
    {
        abort_if(Gate::denies('honor_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.honor.show', compact('honor'));
    }
}
