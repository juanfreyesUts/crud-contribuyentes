<?php $page = 'activities'; ?>
@extends('layouts.main')
@section('title', 'Usuarios')
@section('content')
    <div id="app">
        <div class="page-wrapper">
            <div class="content">
                <div id="standard-modal" class="modal fade" tabindex="-1" aria-labelledby="standard-modalLabel" aria-modal="true" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header border-0 custom-modal-header">
                                <div class="page-title">
                                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Usuario</font></font></h4>
                                </div>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Cerca">
                                    <span aria-hidden="true"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">×</font></font></span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <label class="form-label mb-1" for="">Nombre</label>
                                        <input type="text" v-model="registro.name" class="form-control accion" placeholder="Ingrese nombre">
                                    </div>
                                    <div class="col-12 pb-3">
                                        <label  class="form-label mb-1" for="">Email</label>
                                        <input type="text" v-model="registro.email" class="form-control accion" placeholder="Ingrese correo electrónico">
                                    </div>
                                    <div class="col-12 pb-3">
                                        <label  class="form-label mb-1" for="">Contraseña</label>
                                        <input type="password" v-model="registro.password" class="form-control accion" placeholder="Ingrese contraseña">
                                    </div>
                                </div>
                                <div class="row">
                                    <div  class="col-12 pb-4">
                                        <label class="form-label mb-1">Rol</label>
                                        <select id="sel_registro_role" name=""class="form-control select2 accion">
                                            <option value="0">Seleccione...</option>
                                            <option value="Admin">Admin</option>
                                            <option value="Super Usuario">Super Usuario</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-success" v-show="botonMostrar=='Nuevo'" @click="Crear">Guardar</button>
                                <button type="button" class="btn btn-success"  v-show="botonMostrar=='Editar'" @click="Actualizar">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-btn" v-if="tipo_user=='Super Usuario'">
                    <a href="#" class="btn btn-success btn-added mb-3" @click="Nuevo()">Agregar</a>
                </div>
                <div class="card table-list-card">
                    <div class="card-body">
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap table-borderless" id="table_usuarios">
                                <thead>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th class="no-sort">Acciones</th>
                                </thead>
                                <tbody>
                                    <tr v-for="(user,index) in usuarios" :key="index">
                                        </td>
                                        <td v-text="index+1"></td>
                                        <td v-text="user.nombre"></td>
                                        <td v-text="user.email"></td>
                                        <td v-text="user.role"></td>
                                        <td class="action-table-data">
                                            <button class="btn btn-sm btn-outline-secondary mx-1" v-if="tipo_user=='Super Usuario'" @click="Mostrar(user.id, 'ver')">
                                                Ver
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning mx-1" v-if="tipo_user=='Super Usuario'" @click="Mostrar(user.id, 'editar')">
                                                Editar
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger mx-1" v-if="tipo_user=='Super Usuario'" @click="Eliminar(user.id)">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: white !important;
        }
    </style>
    @stop
    @section('js')
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js" integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> 
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="js/global.js"></script>
    <script src="js/usuarios/usuarios.js"></script>
    @stop
@endsection
