<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // ── Módulo: Seguridad ──────────────────────────────────────────
            ['modulo' => 'Seguridad', 'slug' => 'super.admin',                    'nombre' => 'Super Administrador (acceso total)',          'descripcion' => 'Bypasea todas las verificaciones de permisos.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.clientes.ver',          'nombre' => 'Ver clientes',                                'descripcion' => 'Puede listar y ver detalle de clientes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.clientes.crear',        'nombre' => 'Crear clientes',                              'descripcion' => 'Puede registrar nuevos clientes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.clientes.editar',       'nombre' => 'Editar clientes',                             'descripcion' => 'Puede modificar clientes existentes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.clientes.eliminar',     'nombre' => 'Desactivar clientes',                         'descripcion' => 'Puede activar o desactivar clientes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.sucursales.ver',        'nombre' => 'Ver sucursales',                              'descripcion' => 'Puede listar y ver detalle de sucursales.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.sucursales.crear',      'nombre' => 'Crear sucursales',                            'descripcion' => 'Puede registrar nuevas sucursales.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.sucursales.editar',     'nombre' => 'Editar sucursales',                           'descripcion' => 'Puede modificar sucursales existentes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.sucursales.eliminar',   'nombre' => 'Desactivar sucursales',                       'descripcion' => 'Puede activar o desactivar sucursales.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.usuarios.ver',          'nombre' => 'Ver usuarios',                                'descripcion' => 'Puede listar y ver detalle de usuarios.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.usuarios.crear',        'nombre' => 'Crear usuarios',                              'descripcion' => 'Puede registrar nuevos usuarios.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.usuarios.editar',       'nombre' => 'Editar usuarios',                             'descripcion' => 'Puede modificar usuarios existentes.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.usuarios.eliminar',     'nombre' => 'Desactivar usuarios',                         'descripcion' => 'Puede activar o desactivar usuarios.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.usuarios.asignar_cliente','nombre' => 'Asignar usuario a cliente',                 'descripcion' => 'Puede crear usuarios eligiendo manualmente el cliente destino.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.permisos.gestionar',    'nombre' => 'Gestionar permisos de usuarios',              'descripcion' => 'Puede asignar y revocar permisos directos a usuarios.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.roles.ver',             'nombre' => 'Ver roles',                                   'descripcion' => 'Puede listar y ver roles.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.roles.gestionar',       'nombre' => 'Gestionar roles',                             'descripcion' => 'Puede crear, editar y asignar roles.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.configuracion.timezone','nombre' => 'Cambiar zona horaria del sistema',             'descripcion' => 'Puede modificar la zona horaria del cliente.'],
            ['modulo' => 'Seguridad', 'slug' => 'seguridad.administrar',           'nombre' => 'Administrar seguridad',                       'descripcion' => 'Permiso maestro para administrar seguridad del cliente.'],
            ['modulo' => 'Seguridad', 'slug' => 'roles.ver',                        'nombre' => 'Ver roles (RBAC)',                            'descripcion' => 'Puede ver roles del cliente.'],
            ['modulo' => 'Seguridad', 'slug' => 'roles.crear',                      'nombre' => 'Crear roles',                                 'descripcion' => 'Puede crear nuevos roles para su cliente.'],
            ['modulo' => 'Seguridad', 'slug' => 'roles.eliminar',                   'nombre' => 'Eliminar roles',                              'descripcion' => 'Puede eliminar roles sin usuarios asignados.'],
            ['modulo' => 'Seguridad', 'slug' => 'roles.asignar_permisos',           'nombre' => 'Asignar permisos a roles',                    'descripcion' => 'Puede editar permisos de cada rol.'],
            ['modulo' => 'Seguridad', 'slug' => 'usuarios.asignar_roles',           'nombre' => 'Asignar roles a usuarios',                    'descripcion' => 'Puede asignar uno o varios roles a usuarios.'],
            ['modulo' => 'Configuracion', 'slug' => 'configuracion.editar',         'nombre' => 'Editar configuracion',                        'descripcion' => 'Puede modificar configuraciones importantes del sistema.'],
            ['modulo' => 'Configuracion', 'slug' => 'configuracion.sistema.ver',    'nombre' => 'Ver configuracion del sistema',               'descripcion' => 'Puede visualizar zona horaria y colores del sistema.'],
            ['modulo' => 'Configuracion', 'slug' => 'configuracion.sistema.editar', 'nombre' => 'Editar configuracion del sistema',            'descripcion' => 'Puede actualizar zona horaria y colores del sistema.'],
            ['modulo' => 'Configuracion', 'slug' => 'configuracion.sistema.colores.editar', 'nombre' => 'Editar colores del sistema',      'descripcion' => 'Puede actualizar la paleta visual completa del sistema.'],
            ['modulo' => 'Configuracion', 'slug' => 'configuracion.sistema.zona_horaria.editar', 'nombre' => 'Editar zona horaria del sistema', 'descripcion' => 'Puede modificar la zona horaria del cliente desde configuracion del sistema.'],

            // ── Módulo: Dashboard ──────────────────────────────────────────
            ['modulo' => 'Dashboard', 'slug' => 'dashboard.ver',                   'nombre' => 'Ver dashboard',                               'descripcion' => 'Puede acceder al panel principal.'],

            // ── Módulo: Pacientes ──────────────────────────────────────────
            ['modulo' => 'Pacientes', 'slug' => 'pacientes.ver',                   'nombre' => 'Ver pacientes',                               'descripcion' => 'Puede listar y ver ficha de pacientes.'],
            ['modulo' => 'Pacientes', 'slug' => 'pacientes.crear',                 'nombre' => 'Crear pacientes',                             'descripcion' => 'Puede registrar nuevos pacientes.'],
            ['modulo' => 'Pacientes', 'slug' => 'pacientes.editar',                'nombre' => 'Editar pacientes',                            'descripcion' => 'Puede modificar datos de pacientes.'],
            ['modulo' => 'Pacientes', 'slug' => 'pacientes.eliminar',              'nombre' => 'Eliminar pacientes',                          'descripcion' => 'Puede eliminar registros de pacientes.'],

            // ── Módulo: Citas ──────────────────────────────────────────────
            ['modulo' => 'Citas', 'slug' => 'citas.ver',                           'nombre' => 'Ver citas',                                   'descripcion' => 'Puede ver agenda de citas.'],
            ['modulo' => 'Citas', 'slug' => 'citas.crear',                         'nombre' => 'Crear citas',                                 'descripcion' => 'Puede agendar nuevas citas.'],
            ['modulo' => 'Citas', 'slug' => 'citas.editar',                        'nombre' => 'Editar citas',                                'descripcion' => 'Puede modificar citas existentes.'],
            ['modulo' => 'Citas', 'slug' => 'citas.cancelar',                      'nombre' => 'Cancelar citas',                              'descripcion' => 'Puede cancelar citas.'],

            // ── Módulo: Consultas ──────────────────────────────────────────
            ['modulo' => 'Consultas', 'slug' => 'consultas.ver',                   'nombre' => 'Ver consultas',                               'descripcion' => 'Puede ver historial de consultas.'],
            ['modulo' => 'Consultas', 'slug' => 'consultas.crear',                 'nombre' => 'Registrar consulta',                          'descripcion' => 'Puede registrar nuevas consultas.'],
            ['modulo' => 'Consultas', 'slug' => 'consultas.editar',                'nombre' => 'Editar consultas',                            'descripcion' => 'Puede modificar consultas.'],

            // ── Módulo: Catálogos clínicos ────────────────────────────────
            ['modulo' => 'Especialidades', 'slug' => 'especialidades.ver',     'nombre' => 'Ver especialidades',                          'descripcion' => 'Puede consultar el catalogo de especialidades.'],
            ['modulo' => 'Especialidades', 'slug' => 'especialidades.crear',   'nombre' => 'Crear especialidades',                        'descripcion' => 'Puede registrar nuevas especialidades clinicas.'],
            ['modulo' => 'Especialidades', 'slug' => 'especialidades.editar',  'nombre' => 'Editar especialidades',                       'descripcion' => 'Puede modificar especialidades clinicas.'],
            ['modulo' => 'Especialidades', 'slug' => 'especialidades.eliminar','nombre' => 'Eliminar especialidades',                      'descripcion' => 'Puede eliminar o desactivar especialidades clinicas.'],
            ['modulo' => 'Doctores', 'slug' => 'doctores.ver',           'nombre' => 'Ver doctores',                                'descripcion' => 'Puede consultar el directorio de doctores.'],
            ['modulo' => 'Doctores', 'slug' => 'doctores.crear',         'nombre' => 'Crear doctores',                              'descripcion' => 'Puede registrar nuevos doctores.'],
            ['modulo' => 'Doctores', 'slug' => 'doctores.editar',        'nombre' => 'Editar doctores',                             'descripcion' => 'Puede modificar doctores existentes.'],
            ['modulo' => 'Doctores', 'slug' => 'doctores.eliminar',      'nombre' => 'Eliminar doctores',                           'descripcion' => 'Puede eliminar o desactivar doctores.'],

            // ── Módulo: Historias Clínicas ─────────────────────────────────
            ['modulo' => 'HistoriasClinicas', 'slug' => 'historias.ver',           'nombre' => 'Ver historias clínicas',                      'descripcion' => 'Puede acceder a historias clínicas.'],
            ['modulo' => 'HistoriasClinicas', 'slug' => 'historias.crear',         'nombre' => 'Crear historia clínica',                      'descripcion' => 'Puede iniciar historia clínica de paciente.'],
            ['modulo' => 'HistoriasClinicas', 'slug' => 'historias.editar',        'nombre' => 'Editar historia clínica',                     'descripcion' => 'Puede modificar historia clínica.'],

            // ── Módulo: Odontograma ────────────────────────────────────────
            ['modulo' => 'Odontograma', 'slug' => 'odontograma.ver',               'nombre' => 'Ver odontograma',                             'descripcion' => 'Puede ver el odontograma del paciente.'],
            ['modulo' => 'Odontograma', 'slug' => 'odontograma.editar',            'nombre' => 'Editar odontograma',                          'descripcion' => 'Puede marcar condiciones en el odontograma.'],

            // ── Módulo: Diagnósticos ───────────────────────────────────────
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.ver',             'nombre' => 'Ver diagnósticos',                            'descripcion' => 'Puede consultar diagnósticos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.crear',           'nombre' => 'Registrar diagnóstico',                       'descripcion' => 'Puede crear diagnósticos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.editar',          'nombre' => 'Editar diagnóstico',                          'descripcion' => 'Puede editar diagnósticos clínicos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.eliminar',        'nombre' => 'Eliminar diagnóstico',                        'descripcion' => 'Puede eliminar diagnósticos clínicos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.ver',    'nombre' => 'Ver catálogo de diagnósticos',               'descripcion' => 'Puede consultar el catálogo de diagnósticos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.crear',  'nombre' => 'Crear catálogo de diagnósticos',             'descripcion' => 'Puede registrar diagnósticos de catálogo.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.editar', 'nombre' => 'Editar catálogo de diagnósticos',            'descripcion' => 'Puede editar diagnósticos de catálogo.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.eliminar', 'nombre' => 'Eliminar catálogo de diagnósticos',         'descripcion' => 'Puede activar o inactivar diagnósticos de catálogo.'],

            // ── Módulo: Tratamientos ───────────────────────────────────────
            ['modulo' => 'Tratamientos', 'slug' => 'tratamientos.ver',             'nombre' => 'Ver tratamientos',                            'descripcion' => 'Puede ver planes y tratamientos.'],
            ['modulo' => 'Tratamientos', 'slug' => 'tratamientos.crear',           'nombre' => 'Crear tratamiento',                           'descripcion' => 'Puede crear planes de tratamiento.'],
            ['modulo' => 'Tratamientos', 'slug' => 'tratamientos.editar',          'nombre' => 'Editar tratamiento',                          'descripcion' => 'Puede editar tratamientos.'],
            ['modulo' => 'Tratamientos', 'slug' => 'tratamientos.eliminar',        'nombre' => 'Eliminar tratamiento',                        'descripcion' => 'Puede activar o desactivar tratamientos de catálogo.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.ver',  'nombre' => 'Ver planes de tratamiento',                  'descripcion' => 'Puede consultar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.crear', 'nombre' => 'Crear planes de tratamiento',                'descripcion' => 'Puede crear planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.editar', 'nombre' => 'Editar planes de tratamiento',              'descripcion' => 'Puede editar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.aprobar', 'nombre' => 'Aprobar planes de tratamiento',            'descripcion' => 'Puede aprobar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.cancelar', 'nombre' => 'Cancelar planes de tratamiento',          'descripcion' => 'Puede cancelar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.agregar', 'nombre' => 'Agregar detalle de plan',    'descripcion' => 'Puede agregar detalles al plan de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.editar', 'nombre' => 'Editar detalle de plan',      'descripcion' => 'Puede editar detalles del plan de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.eliminar', 'nombre' => 'Eliminar detalle de plan',  'descripcion' => 'Puede eliminar detalles del plan de tratamiento.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.ver', 'nombre' => 'Ver procedimientos realizados',          'descripcion' => 'Puede consultar procedimientos realizados.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.crear', 'nombre' => 'Registrar procedimiento realizado',   'descripcion' => 'Puede registrar procedimientos realizados.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.editar', 'nombre' => 'Editar procedimiento realizado',     'descripcion' => 'Puede editar procedimientos realizados.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.eliminar', 'nombre' => 'Eliminar procedimiento realizado', 'descripcion' => 'Puede eliminar procedimientos realizados.'],

            // ── Módulo: Pagos ──────────────────────────────────────────────
            ['modulo' => 'Pagos', 'slug' => 'pagos.ver',                           'nombre' => 'Ver pagos',                                   'descripcion' => 'Puede consultar pagos y cobros.'],
            ['modulo' => 'Pagos', 'slug' => 'pagos.registrar',                     'nombre' => 'Registrar pago',                              'descripcion' => 'Puede registrar cobros a pacientes.'],
            ['modulo' => 'Pagos', 'slug' => 'pagos.anular',                        'nombre' => 'Anular pago',                                 'descripcion' => 'Puede anular pagos registrados.'],

            // ── Módulo: Inventario ─────────────────────────────────────────
            ['modulo' => 'Inventario', 'slug' => 'inventario.ver',                 'nombre' => 'Ver inventario',                              'descripcion' => 'Puede consultar insumos y stock.'],
            ['modulo' => 'Inventario', 'slug' => 'inventario.crear',               'nombre' => 'Crear insumo',                                'descripcion' => 'Puede registrar nuevos insumos.'],
            ['modulo' => 'Inventario', 'slug' => 'inventario.editar',              'nombre' => 'Editar insumo',                               'descripcion' => 'Puede modificar insumos.'],
            ['modulo' => 'Inventario', 'slug' => 'inventario.movimientos',         'nombre' => 'Registrar movimiento de inventario',          'descripcion' => 'Puede ingresar/egresar stock.'],

            // ── Módulo: Archivos ───────────────────────────────────────────
            ['modulo' => 'Archivos', 'slug' => 'archivos.ver',                     'nombre' => 'Ver archivos',                                'descripcion' => 'Puede ver archivos adjuntos.'],
            ['modulo' => 'Archivos', 'slug' => 'archivos.subir',                   'nombre' => 'Subir archivos',                              'descripcion' => 'Puede subir archivos a pacientes/consultas.'],
            ['modulo' => 'Archivos', 'slug' => 'archivos.eliminar',                'nombre' => 'Eliminar archivos',                           'descripcion' => 'Puede eliminar archivos.'],

            // ── Módulo: Reportes ───────────────────────────────────────────
            ['modulo' => 'Reportes', 'slug' => 'reportes.ver',                     'nombre' => 'Ver reportes',                                'descripcion' => 'Puede acceder a reportes generales.'],
            ['modulo' => 'Reportes', 'slug' => 'reportes.exportar',                'nombre' => 'Exportar reportes',                           'descripcion' => 'Puede descargar reportes en Excel/PDF.'],
        ];

        $now = now();

        foreach ($permisos as $permiso) {
            DB::table('permisos')->updateOrInsert(
                ['slug' => $permiso['slug']],
                [
                    'nombre' => $permiso['nombre'],
                    'modulo' => $permiso['modulo'],
                    'descripcion' => $permiso['descripcion'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        // Bootstrap RBAC for existing data: create one admin role per client
        // and attach it to one initial active user if there are no user-role assignments yet.
        $permisoAdminId = DB::table('permisos')->where('slug', 'seguridad.administrar')->value('id');

        if (! $permisoAdminId) {
            return;
        }

        $clientes = DB::table('clientes')->select('id')->get();

        foreach ($clientes as $cliente) {
            DB::table('roles')->updateOrInsert(
                ['cliente_id' => $cliente->id, 'nombre' => 'Administrador'],
                [
                    'descripcion' => 'Rol base para administracion completa del cliente.',
                    'activo' => 1,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $rolAdminId = DB::table('roles')
                ->where('cliente_id', $cliente->id)
                ->where('nombre', 'Administrador')
                ->value('id');

            if (! $rolAdminId) {
                continue;
            }

            DB::table('rol_permiso')->updateOrInsert(
                ['rol_id' => $rolAdminId, 'permiso_id' => $permisoAdminId],
                []
            );

            $yaTieneAsignaciones = DB::table('usuario_rol')
                ->join('usuarios', 'usuarios.id', '=', 'usuario_rol.usuario_id')
                ->where('usuarios.cliente_id', $cliente->id)
                ->exists();

            if ($yaTieneAsignaciones) {
                continue;
            }

            $usuarioInicialId = DB::table('usuarios')
                ->where('cliente_id', $cliente->id)
                ->where('activo', 1)
                ->orderBy('id')
                ->value('id');

            if ($usuarioInicialId) {
                DB::table('usuario_rol')->updateOrInsert(
                    ['usuario_id' => $usuarioInicialId, 'rol_id' => $rolAdminId],
                    []
                );
            }
        }
    }
}
