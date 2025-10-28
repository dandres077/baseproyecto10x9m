@extends('layouts.app')
@section('title', $titulo .' | '.config('app.name'))
@section('style')
@endsection
@section('content')
<main class="grow pt-5" id="content" role="content">
   <!-- Container -->
   <div class="kt-container-fixed" id="contentContainer">
   </div>
   <!-- End of Container -->
   <!-- Container -->
     <div class="kt-container-fixed">
      <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
       <div class="flex flex-col justify-center gap-2">
        <h1 class="text-xl font-medium leading-none text-mono">
         {{$titulo}}
        </h1>
        <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground">
         Información general
        </div>
       </div>
      </div>
     </div>
     <!-- End of Container -->
   <div class="kt-container-fixed">
      <!-- begin: grid -->
      <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 lg:gap-7.5">
         <div class="col-span-2">
            <div class="flex flex-col gap-5 lg:gap-7.5">
               <div class="kt-card">
                  <div class="kt-card-header" id="webhooks">
                     <h3 class="kt-card-title">
                        Crear registro
                     </h3>
                  </div>
                  <form method="post" class="form-horizontal" action="{{ url('admin/usuarios/store')}}" autocomplete="off">
                     {{ csrf_field()}}
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Nombres
                           </span>
                           <div class="grow min-w-48">
                              <input class="kt-input w-full" type="text" name="name" id="name"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Apellidos
                           </span>
                           <div class="grow min-w-48">
                              <input class="kt-input w-full" type="text" name="last" id="last"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Email
                           </span>
                           <div class="grow min-w-48">
                              <input class="kt-input w-full" type="text" name="email" id="email"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Contraseña
                           </span>
                           <div class="grow min-w-48">
                              <input class="kt-input w-full" type="password" name="password" id="password"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Rol
                           </span>
                           <div class="grow min-w-48">
                              @foreach ($roles as $rol)
					                    <input type="checkbox" value="{{$rol->id}}" name="roles[]" id="roles[]" class="kt-checkbox kt-checkbox-sm">
					                    {{ $rol->name }} </label><br>
					                    @endforeach
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-footer justify-center">
                        <div class="flex items-center gap-2.5">
                           <a class="kt-btn kt-btn-outline" href="{{ url ('admin/usuarios')}}">
                           Cancelar
                           </a>
                           <button type="submit" class="kt-btn kt-btn-primary" >
                           Crear
                           </button>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- end: grid -->
   </div>
   <!-- End of Container -->
</main>
@endsection
@section('scripts')
<script>
    // Obtener el input de la contraseña
    const passwordInput = document.getElementById('password');

    // Evento al hacer clic (focus)
    passwordInput.addEventListener('focus', function() {
        passwordInput.type = 'text';  // Cambia a tipo 'text' para mostrar la contraseña
    });

    // Evento al quitar el clic (blur)
    passwordInput.addEventListener('blur', function() {
        passwordInput.type = 'password';  // Cambia nuevamente a tipo 'password' para ocultarla
    });
</script>
@endsection