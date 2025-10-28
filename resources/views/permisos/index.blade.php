@extends('layouts.app')
@section('title', $titulo .' | '.config('app.name'))
@section('style')
<style type="text/css">
   .formulario-eliminar {
   margin: 0 !important;
   padding: 0 !important;
   }
   .formulario-eliminar .kt-menu-link {
   width: 100%;
   text-align: left;
   background: none;
   border: none;
   cursor: pointer;
   display: flex;
   align-items: center;
   margin: 0;
   font-family: inherit;
   font-size: inherit;
   line-height: inherit;
   }
</style>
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
   <!-- Container -->
   <div class="kt-container-fixed">
   <div class="space-y-5">
      <!-- Exitoso -->
      @if (session('success'))
      <div class="kt-alert kt-alert-success" id="alert_3">
         <div class="kt-alert-icon">
            <svg
               xmlns="http://www.w3.org/2000/svg"
               width="24"
               height="24"
               viewBox="0 0 24 24"
               fill="none"
               stroke="currentColor"
               stroke-width="2"
               stroke-linecap="round"
               stroke-linejoin="round"
               class="lucide lucide-info"
               aria-hidden="true"
               >
               <circle cx="12" cy="12" r="10"></circle>
               <path d="M12 16v-4"></path>
               <path d="M12 8h.01"></path>
            </svg>
         </div>
         <div class="kt-alert-title">{{ session('success') }}</div>
         <div class="kt-alert-toolbar">
            <div class="kt-alert-actions">
               <button class="kt-alert-close" data-kt-dismiss="#alert_3">
                  <svg
                     xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="lucide lucide-x"
                     aria-hidden="true"
                     >
                     <path d="M18 6 6 18"></path>
                     <path d="m6 6 12 12"></path>
                  </svg>
               </button>
            </div>
         </div>
      </div>

      @endif
      @if (session('danger'))
      <!-- No exitoso -->
      <div class="kt-alert kt-alert-destructive" id="alert_5">
         <div class="kt-alert-icon">
            <svg
               xmlns="http://www.w3.org/2000/svg"
               width="24"
               height="24"
               viewBox="0 0 24 24"
               fill="none"
               stroke="currentColor"
               stroke-width="2"
               stroke-linecap="round"
               stroke-linejoin="round"
               class="lucide lucide-info"
               aria-hidden="true"
               >
               <circle cx="12" cy="12" r="10"></circle>
               <path d="M12 16v-4"></path>
               <path d="M12 8h.01"></path>
            </svg>
         </div>
         <div class="kt-alert-title">{{ session('danger') }}</div>
         <div class="kt-alert-toolbar">
            <div class="kt-alert-actions">
               <button class="kt-alert-close" data-kt-dismiss="#alert_5">
                  <svg
                     xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="lucide lucide-x"
                     aria-hidden="true"
                     >
                     <path d="M18 6 6 18"></path>
                     <path d="m6 6 12 12"></path>
                  </svg>
               </button>
            </div>
         </div>
      </div>
      <br>
      @endif
   </div>

   <div class="grid gap-5 lg:gap-7.5">
      <div class="kt-card kt-card-grid min-w-full">
         <div class="kt-card-header flex-wrap gap-2">
            <h3 class="kt-card-title text-sm">
               {{ $titulo }}
            </h3>
            <div class="flex flex-wrap gap-2 lg:gap-5">
               <div class="flex">
                  <label class="kt-input">
                  <i class="ki-filled ki-magnifier">
                  </i>
                  <input data-kt-datatable-search="#team_crew_table" placeholder="Buscar" type="text" value=""/>
                  </label>
               </div>
            </div>
         </div>
         <div class="kt-card-content">
            <div data-kt-datatable="true" data-kt-datatable-state-save="false" id="team_crew_table">
               <div class="kt-scrollable-x-auto">
                  <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true">
                     <thead>
                        <tr>
                           <th class="w-[60px] text-center">
                           </th>
                           <th class="min-w-[300px]">
                              <span class="kt-table-col">
                              <span class="kt-table-col-label">
                              Nombre
                              </span>
                              <span class="kt-table-col-sort">
                              </span>
                              </span>
                           </th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($data as $permisos)
                        <tr>
                           <td class="text-center">
                              {{$permisos->id}}
                           </td>
                           <td>
                              <div class="flex items-center gap-2.5">
                                 <div class="flex flex-col">
                                    <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                    {{$permisos->name}}
                                    </a>
                                    <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                    Permiso
                                    </a>
                                 </div>
                                 </img>
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
                  </div>
                  <div class="kt-card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-secondary-foreground text-sm font-medium">
                     <div class="flex items-center gap-2 order-2 md:order-1">
                        Viendo
                        <select class="kt-select w-16" data-kt-datatable-size="true" data-kt-select="" name="perpage">
                        </select>
                        por página
                     </div>
                     <div class="flex items-center gap-4 order-1 md:order-2">
                        <span data-kt-datatable-info="true">
                        </span>
                        <div class="kt-datatable-pagination" data-kt-datatable-pagination="true">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- End of Container -->
</main>
@endsection
@section('scripts')
@endsection