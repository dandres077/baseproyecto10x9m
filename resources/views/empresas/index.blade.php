@extends('layouts.app')

@section('title', $titulo .' | '.config('app.name'))

@section('style')
<link href="{{ asset('assets/css/datatables_style.css')}}" rel="stylesheet" type="text/css" /> 
<link href="{{ asset('assets/css/datatables_style_personalized.css')}}" rel="stylesheet" type="text/css" /> 
@endsection

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">{{$titulo}}</h1>
                <!--end::Title-->
                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ url('home') }}" class="text-muted text-hover-primary">Inicio</a>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">{{$titulo}}</li>
                    <!--end::Item-->
                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page title-->
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <!--begin::Primary button-->
                <a href="{{ url ('admin/empresas/create')}}" class="btn btn-sm fw-bold btn-primary">Crear</a>
                <!--end::Primary button-->
            </div>
            <!--end::Actions-->
        </div>
        <!--end::Toolbar container-->
    </div>
    <!--end::Toolbar-->
    <!--begin::Content-->

    
    
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container container-fluid">

        	<!-- Exitoso -->
        	@if (session('success'))
        	<div class="notice d-flex bg-light-success rounded border-success border border-dashed mb-12 p-6" id="successAlert">
		    <i class="ki-duotone ki-information fs-2tx text-success me-4">
		        <span class="path1"></span>
		        <span class="path2"></span>
		        <span class="path3"></span>
		    </i>
		    <div class="d-flex flex-stack flex-grow-1">
		        <div class="fw-semibold">
		            <h4 class="text-gray-900 fw-bold">{{ session('success') }}</h4>
		        </div>
		        </div>
		    </div>
		    @endif
		    @if (session('danger'))
		    <!-- No exitoso -->
        	<div class="notice d-flex bg-light-danger rounded border-danger border border-dashed mb-12 p-6" id="dangerAlert">
		    <i class="ki-duotone ki-information fs-2tx text-danger me-4">
		        <span class="path1"></span>
		        <span class="path2"></span>
		        <span class="path3"></span>
		    </i>
		    <div class="d-flex flex-stack flex-grow-1">
		        <div class="fw-semibold">
		            <h4 class="text-gray-900 fw-bold">{{ session('danger') }}</h4>
		        </div>
		        </div>
		    </div>
		    @endif

        	<div class="card mb-5 mb-xl-8">
	        	<div class="kt-portlet__body">
	        		<div class="card-body py-3">
			            <div class="table-responsive">
			            <!--begin: Datatable -->
			             <table class="table table-striped table-bordered table-hover dataTables-example" >
			                <thead>
			                <tr>
			                    <th>Id</th>
			                    <th>País</th>
			                    <th>Departamento</th>
			                    <th>Ciudad</th>
			                    <th>Nombre</th>
			                    <th></th>
			                    <th></th>
			                </tr>
			                </thead>
			                <tbody>
			                @foreach ($data as $empresas)
			                <tr class="gradeX">
			                    <td>{{$empresas->id}}</td>
			                    <td>{{$empresas->nom_pais}}</td>
			                    <td>{{$empresas->nom_departamento}}</td>
			                    <td>{{$empresas->nom_ciudad}}</td>
			                    <td>{{$empresas->nombre}}</td>
			                    <td>
			                    	@if($empresas->status == 1)
			                    		<span class="badge badge-light-success">Activo</span>
			                    	@else
			                    		<span class="badge badge-light-warning">Inactivo</span>
			                    	@endif
			                    </td>

			                    <td>			                    
			                    	<div class="card-toolbar">
										<!--begin::Menu-->
										<button class="btn btn-icon btn-color-gray-500 btn-active-color-primary justify-content-end" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
											<i class="ki-duotone ki-dots-square fs-1">
												<span class="path1"></span>
												<span class="path2"></span>
												<span class="path3"></span>
												<span class="path4"></span>
											</i>
										</button><div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px" data-kt-menu="true" style="">
											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<div class="menu-content fs-6 text-gray-900 fw-bold px-3 py-4">Acciones</div>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu separator-->
											<div class="separator mb-3 opacity-75"></div>
											<!--end::Menu separator-->
											<!--begin::Menu item-->
											@can('empresas.edit')
											<div class="menu-item px-3">
												<a href="{{ url('admin/empresas/'.$empresas->id.'/edit')}}" class="menu-link px-3" title="Edit">Editar</a>
											</div>
											@endcan
											<!--end::Menu item-->
											@can('empresas.active')                   
						                    @if ($empresas->status==1)
											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<a href="{{ url('admin/empresas/'.$empresas->id.'/inactive')}}" class="menu-link px-3" title="Edit">Inactivar</a>
											</div>
											<!--end::Menu item-->
											@else
											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<a href="{{ url('admin/empresas/'.$empresas->id.'/active')}}" class="menu-link px-3" title="Edit">Activar</a>
											</div>
											<!--end::Menu item-->
											@endif
											@endcan  
											<div class="separator mt-3 opacity-75"></div>

											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<div class="menu-content px-3 py-3">
													<form method="post" action="{{ url('admin/empresas/'.$empresas->id)}}" class="formulario-eliminar">
					                                    @method('DELETE')
					                                    {{ csrf_field() }}
					                                    <button type="submit" type="button" class="btn btn-primary btn-sm px-4">Eliminar</button>
					                                </form>
												</div>
											</div>

											<!--end::Menu item-->
										</div>
										<!--end::Menu-->
									</div>
			                    </td>

			                </tr>
			                @endforeach 
			                </tbody>
			                <tfoot>
			                <tr>
			                    <th>Id</th>
			                    <th>País</th>
			                    <th>Departamento</th>
			                    <th>Ciudad</th>
			                    <th>Nombre</th>
			                    <th></th>
			                    <th></th>
			                </tr>
			                </tfoot>
			                </table>
			            </div>
			            <!--end: Datatable -->
			        </div>
	        	</div>
	        </div>
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>

@endsection

@section('scripts')


<script src="{{ asset('assets/js/datatables.min.js')}}"></script> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

@if(session('eliminar')=='ok')
<script>
    Swal.fire(
      '¡Eliminado!',
      'Registro eliminado exitosamente.',
      'success'
    )
</script>

@endif

<script>

    $('.formulario-eliminar').submit(function(e){
        e.preventDefault();
        Swal.fire({
          title: '¿Esta seguro?',
          text: "¡No podra revertir esta acción!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, estoy seguro',
          cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.value) {
              this.submit();
            }          
        })
    });
    
</script>

<!-- Page-Level Scripts -->
<script>
$(document).ready(function(){
    $('.dataTables-example').DataTable({
        "order": [[ 0 ,"asc" ]], //or asc 
        pageLength: 25,
        responsive: true,
        dom: '<"html5buttons"B>lTfgitp',
        buttons: [
            {extend: 'copy'},
            {extend: 'csv'},
            {extend: 'excel', title: 'DocumentoExcel'},
            {extend: 'pdf', title: 'DocumentoPDF'},
            {extend: 'print',
             customize: function (win){
                    $(win.document.body).addClass('white-bg');
                    $(win.document.body).css('font-size', '10px');
                    $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
            }
            }
        ],
        "language":{
            "info": "_TOTAL_ registros",
            "search": "Buscar &nbsp;",
            "paginate":{
                "next": "Siguiente",
                "previous": "Anterior",
            },
            "lengthMenu": 'Ver <select>'+
                        '<option value="10">10</option>'+
                        '<option value="30">30</option>'+
                        '<option value="-1">Todo</option>'+
                        '</select>  &nbsp;&nbsp;',
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "emptyTable": "No hay datos",
            "infoEmpty": "",
            "infoFiltered": ""
        }

    });

});


// Assuming you have a script tag in your HTML
setTimeout(function() {
    var alertElement = document.getElementById("successAlert", "dangerAlert");
    alertElement.classList.add("d-none"); // Add a class to hide the element
}, 2000); // Adjust the delay in milliseconds (3000 milliseconds = 3 seconds)


</script>

@endsection