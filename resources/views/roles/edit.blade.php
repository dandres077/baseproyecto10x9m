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
                        Editar registro
                     </h3>
                  </div>
                  <form method="post" class="form-horizontal" action="{{ url('admin/roles/'.$roles->id.'/edit')}}"  autocomplete="off">
                     {{ csrf_field()}}
                     <div class="kt-card-content grid gap-5">
                        <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
                           <span class="kt-form-label max-w-32 w-full">
                           Nombre
                           </span>
                           <div class="grow min-w-48">
                              <input class="kt-input w-full" type="text" name="name" id="name" value="{{ old('name', $roles->name) }}"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content grid gap-5">
					    <div class="flex items-center flex-wrap lg:flex-nowrap gap-2.5">
      					        <span class="kt-form-label max-w-32 w-full lg:w-32">
      					            Permisos
      					        </span>
      					        <div class="flex-1 w-full">
                               <div class="grid grid-cols-3 gap-4 w-full">
                                   @php $columnCount = 0; @endphp
                                   @foreach ($permisos as $permiso)
                                       <div>
                                           @if ($contador == 0)
                                               <label class="flex items-center cursor-pointer">
                                                   <input 
                                                       type="checkbox" 
                                                       value="{{$permiso->id}}" 
                                                       name="permisos[]" 
                                                       id="permisos[]"
                                                       class="kt-checkbox kt-checkbox-sm mr-2"
                                                   >
                                                   <span class="text-sm">{{ $permiso->name }}</span>
                                               </label>
                                           @else
                                               @foreach ($rol_permisos as $rolp)
                                                   @if ($permiso->id == $rolp->permission_id)
                                                       <label class="flex items-center cursor-pointer">
                                                           <input 
                                                               type="checkbox" 
                                                               value="{{$permiso->id}}" 
                                                               name="permisos[]" 
                                                               id="permisos[]"
                                                               checked="checked"
                                                               class="kt-checkbox kt-checkbox-sm mr-2"
                                                           >
                                                           <span class="text-sm">{{ $permiso->name }}</span>
                                                       </label>
                                                       @php $columnCount++; @endphp
                                                       @break
                                                   @endif
                                               @endforeach
                                               @if ($permiso->id != $rolp->permission_id)
                                                   <label class="flex items-center cursor-pointer">
                                                       <input 
                                                           type="checkbox" 
                                                           value="{{$permiso->id}}" 
                                                           name="permisos[]" 
                                                           id="permisos[]"
                                                           class="kt-checkbox kt-checkbox-sm mr-2"
                                                       >
                                                       <span class="text-sm">{{ $permiso->name }}</span>
                                                   </label>
                                                   @php $columnCount++; @endphp
                                               @endif
                                           @endif
                                       </div>
                                       @if ($columnCount % 3 === 0 && $columnCount > 0)
                                   </div>
                                   <div class="grid grid-cols-3 gap-4 w-full">
                                       @endif
                                   @endforeach
                               </div>
                           </div>
      					    </div>
      					</div>
                     <div class="kt-card-footer justify-center">
                        <div class="flex items-center gap-2.5">
                           <a class="kt-btn kt-btn-outline" href="{{ url ('admin/roles')}}">
                           Cancelar
                           </a>
                           <button type="submit" class="kt-btn kt-btn-primary" >
                           Actualizar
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
@endsection