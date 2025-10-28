@extends('layouts.app')

@section('title', $titulo .' | '.config('app.name'))

@section('style')

@endsection

@section('content')
<div class="d-flex flex-column flex-column-fluid">
	<!--begin::Toolbar-->
	<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
		<!--begin::Toolbar container-->
		<div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
			<!--begin::Page title-->
			<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
				<!--begin::Title-->
				<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">{{ $titulo }}</h1>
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
					<li class="breadcrumb-item text-muted">{{ $titulo }}</li>
					<!--end::Item-->
				</ul>
				<!--end::Breadcrumb-->
			</div>
			<!--end::Page title-->
		</div>
		<!--end::Toolbar container-->
	</div>
	<!--end::Toolbar-->
	<!--begin::Content-->
	<div id="kt_app_content" class="app-content flex-column-fluid">
		<!--begin::Content container-->
		<div id="kt_app_content_container" class="app-container container-xxl">
			<!--begin::Card-->
			<div class="card card-flush" data-select2-id="select2-data-129-2sy4">
				<!--begin::Card body-->
				<div class="card-body" data-select2-id="select2-data-128-5bgv">
					<!--begin::Form-->
					<form method="post" class="form-horizontal" action="{{ url('admin/empresas/store')}}" autocomplete="off">
						{{ csrf_field()}}

						<div class="row">
							<div class="col-sm-6">
								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Nombre</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $data->nombre) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">N° documento</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="n_documento" id="n_documento" class="form-control" value="{{ old('n_documento', $data->n_documento) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Email</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="email" id="email" class="form-control" value="{{ old('email', $data->email) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Teléfono</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="telefono" id="telefono" class="form-control" value="{{ old('telefono', $data->telefono) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->

								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Celular</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="celular" id="celular" class="form-control" value="{{ old('celular', $data->celular) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->
							</div>

							<div class="col-sm-6">
								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">País</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<select class="form-control" name="pais_id" id="pais_id">
		                  @foreach ($paises as $data)
		                      <option value="{{ $data->id }}"> {{ $data->nombre }}</option>
		                  @endforeach                                                  
		                  </select>
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->

								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Departamento</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<select class="form-control" name="departamento_id" id="departamento_id">                                       
		                                </select>
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->

								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Ciudad</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<select class="form-control" name="ciudad_id" id="ciudad_id">                                       
		                                </select>
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->


								<!--begin::Input group-->
								<div class="fv-row row mb-7">
									<!--begin::Col-->
									<div class="col-md-3 d-flex align-items-center">
										<!--begin::Label-->
										<label class="fs-6 fw-semibold">Direccíón</label>
										<!--end::Label-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-md-9">
										<!--begin::Input-->
										<input name="direccion" id="direccion" class="form-control" value="{{ old('celular', $data->celular) }}">
										<!--end::Input-->
									</div>
									<!--end::Col-->
								</div>
								<!--end::Input group-->

								<!--begin::Action buttons-->
								<div class="row mt-12">
									<div class="col-md-9 offset-md-3">
										<!--begin::Cancel-->
										<a href="{{ url ('admin/empresas')}}" class="btn btn-light me-3">Cancelar</a>
										<!--end::Cancel-->
										<!--begin::Button-->
										<button type="submit" class="btn btn-primary" >
											<span class="indicator-label">Guardar</span>
											<span class="indicator-progress">Por favor espere ... 
											<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
										</button>
										<!--end::Button-->
									</div>
								</div>
								<!--begin::Action buttons-->
							</div>
						</div>					
					</form>
					<!--end::Form-->
				</div>
				<!--end::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Content container-->
	</div>
	<!--end::Content-->
</div>
@endsection

@section('scripts')
<script type="text/javascript">
  $('#pais_id').on('change', function(e){
    console.log(e);
    var departamento_id = e.target.value;

    $('#departamento_id').empty();

    $.get("{{env('APP_URL')}}/api/paises/" + departamento_id,function(data) {
      console.log(data);

      $.each(data, function(index, regenciesObj){
        $('#departamento_id').append('<option value="'+ regenciesObj.id +'">'+ regenciesObj.nombre +'</option>');
      })
    });
  });

</script>

<script type="text/javascript">
  $('#departamento_id').on('change', function(e){
    console.log(e);
    var ciudad_id = e.target.value;

    $('#ciudad_id').empty();

    $.get("{{env('APP_URL')}}/api/departamentos/" + ciudad_id,function(data) {
      console.log(data);

      $.each(data, function(index, regenciesObj){
        $('#ciudad_id').append('<option value="'+ regenciesObj.id +'">'+ regenciesObj.nombre +'</option>');
      })
    });
  });

</script>
@endsection