<?php $page = 'activities'; ?>
@extends('layouts.main')
@section('title', 'Contribuyentes')
@section('content')
    <div id="app">
        <div class="page-wrapper">
            <div class="content">
                <comp-modal-contribuyentes
                    ref="CompModalContribuyentes"
                ></comp-modal-contribuyentes>
                <div class="page-btn" v-if="tipo_user=='Super Usuario'">
                    <a href="#" class="btn btn-success btn-added mb-3" @click="Nuevo()">Agregar</a>
                </div>
                <div class="card table-list-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap table-borderless" id="table_contribuyentes">
                                <thead>
                                    <th>Tipo Documento</th>
                                    <th>Documento</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Teléfono</th>
                                    <th class="no-sort">Acciones</th>
                                </thead>
                                <tbody>
                                    <tr v-for="(item,index) in contribuyentes">
                                        <td>
                                            <span v-text="item.nom_tipo_documento"></span>
                                        </td>
                                        <td>
                                            <span v-text="item.documento"></span>
                                        </td>
                                        <td>
                                            <span v-text="item.nombres"></span>
                                        </td>
                                        <td>
                                            <span v-text="item.apellidos"></span>
                                        </td>
                                        <td>
                                            <span v-text="item.telefono"></span>
                                        </td>
                                        <td class="action-table-data">
                                            <button class="btn btn-sm btn-outline-secondary mx-1"
                                                @click="Mostrar(item.id, 'ver')"> Ver
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning mx-1" v-if="tipo_user=='Super Usuario'"
                                                @click="Mostrar(item.id, 'editar')"> Editar
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger mx-1" v-if="tipo_user=='Super Usuario'"
                                                @click="Eliminar(item.id)"> Eliminar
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
@stop
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">   
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: white !important;
        }
    </style>
@stop
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
        integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js"
        integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/contribuyentes/componentes/comp-modal-contribuyentes.js"></script>
    <script src="js/global.js"></script>
    <script src="js/contribuyentes/contribuyentes.js"></script>
@stop
{{-- @if(session('frecuencia_letras'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let resultado = @json(session('frecuencia_letras'));
        let mensaje = "";

        for (let letra in resultado) {
            mensaje += `${letra}: ${resultado[letra]}<br>`;
        }

        Swal.fire({
            title: 'Frecuencia de Letras',
            html: mensaje,
            icon: 'info',
            confirmButtonText: 'Cerrar'
        });
    });
</script>
@endif --}}
