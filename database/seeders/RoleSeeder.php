<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'admin',
                'descripcion' => 'Administrador del sistema con todos los permisos',
                'permisos' => [
                    'users.create', 'users.read', 'users.update', 'users.delete',
                    'estudiantes.create', 'estudiantes.read', 'estudiantes.update', 'estudiantes.delete',
                    'profesores.create', 'profesores.read', 'profesores.update', 'profesores.delete',
                    'materias.create', 'materias.read', 'materias.update', 'materias.delete',
                    'calificaciones.create', 'calificaciones.read', 'calificaciones.update', 'calificaciones.delete',
                    'asistencias.create', 'asistencias.read', 'asistencias.update', 'asistencias.delete',
                    'inscripciones.create', 'inscripciones.read', 'inscripciones.update', 'inscripciones.delete',
                    'periodos.create', 'periodos.read', 'periodos.update', 'periodos.delete',
                    'reportes.generate', 'reportes.export',
                ],
                'activo' => true,
            ],
            [
                'nombre' => 'profesor',
                'descripcion' => 'Profesor con permisos para gestionar sus materias',
                'permisos' => [
                    'materias.read',
                    'calificaciones.create', 'calificaciones.read', 'calificaciones.update',
                    'asistencias.create', 'asistencias.read', 'asistencias.update',
                    'inscripciones.read',
                    'estudiantes.read',
                ],
                'activo' => true,
            ],
            [
                'nombre' => 'estudiante',
                'descripcion' => 'Estudiante con permisos de consulta',
                'permisos' => [
                    'calificaciones.read',
                    'asistencias.read',
                    'inscripciones.read',
                    'materias.read',
                ],
                'activo' => true,
            ],
            [
                'nombre' => 'coordinador',
                'descripcion' => 'Coordinador académico',
                'permisos' => [
                    'estudiantes.read', 'estudiantes.update',
                    'profesores.read',
                    'materias.create', 'materias.read', 'materias.update',
                    'calificaciones.read',
                    'asistencias.read',
                    'inscripciones.create', 'inscripciones.read', 'inscripciones.update',
                    'periodos.create', 'periodos.read', 'periodos.update',
                    'reportes.generate', 'reportes.export',
                ],
                'activo' => true,
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
