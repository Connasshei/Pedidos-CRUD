<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DetallePedidoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class DetallePedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $detallePedidos = DetallePedido::paginate();

        return view('detalle-pedidos.index', compact('detallePedidos'))
            ->with('i', ($request->input('page', 1) - 1) * $detallePedidos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $detallePedido = new DetallePedido();

        return view('detalle-pedidos.create', compact('detallePedido'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DetallePedidoRequest $request): RedirectResponse
    {
        DetallePedido::create($request->validated());

        return Redirect::route('detalle-pedidos.index')
            ->with('success', 'DetallePedido created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $detallePedido = DetallePedido::find($id);

        return view('detalle-pedidos.show', compact('detallePedido'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $detallePedido = DetallePedido::find($id);

        return view('detalle-pedidos.edit', compact('detallePedido'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DetallePedidoRequest $request, DetallePedido $detallePedido): RedirectResponse
    {
        $detallePedido->update($request->validated());

        return Redirect::route('detalle-pedidos.index')
            ->with('success', 'DetallePedido updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        DetallePedido::find($id)->delete();

        return Redirect::route('detalle-pedidos.index')
            ->with('success', 'DetallePedido deleted successfully');
    }
}
