<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fq;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FqController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('fq_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.fq.index');
    }

    public function create()
    {
        abort_if(Gate::denies('fq_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.fq.create');
    }

    public function edit(Fq $fq)
    {
        abort_if(Gate::denies('fq_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.fq.edit', compact('fq'));
    }

    public function show(Fq $fq)
    {
        abort_if(Gate::denies('fq_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.fq.show', compact('fq'));
    }
}
