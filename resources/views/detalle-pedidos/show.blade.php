@extends('layouts.app')

@section('template_title')
    {{ $detallePedido->name ?? __('Show') . " " . __('Detalle Pedido') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Detalle Pedido</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('detalle-pedidos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Cantidad:</strong>
                                    {{ $detallePedido->cantidad }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Precio Unitario:</strong>
                                    {{ $detallePedido->precio_unitario }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Pedido Id:</strong>
                                    {{ $detallePedido->pedido_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Producto Id:</strong>
                                    {{ $detallePedido->producto_id }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
