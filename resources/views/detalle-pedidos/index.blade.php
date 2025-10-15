@extends('adminlte::page')

@section('template_title')
    Detalle Pedidos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Detalle Pedidos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('detalle-pedidos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
									<th >Cantidad</th>
									<th >Precio Unitario</th>
									<th >Pedido Id</th>
									<th >Producto Id</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detallePedidos as $detallePedido)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $detallePedido->cantidad }}</td>
										<td >{{ $detallePedido->precio_unitario }}</td>
										<td >{{ $detallePedido->pedido_id }}</td>
										<td >{{ $detallePedido->producto_id }}</td>

                                            <td>
                                                <form action="{{ route('detalle-pedidos.destroy', $detallePedido->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('detalle-pedidos.show', $detallePedido->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('detalle-pedidos.edit', $detallePedido->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $detallePedidos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
