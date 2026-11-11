<?php

namespace Database\Seeders\Support;

use App\Enums\Support\SupportPermission;
use App\Models\Permission;
use App\Models\Support\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Crea los permisos del módulo y las categorías iniciales.
 * NO asigna permisos a ningún rol: eso se hace desde la gestión de roles.
 * Es idempotente: no duplica ni pisa lo que ya existe.
 */
class SupportSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            SupportPermission::AGENT => ['Atender tickets de soporte', 'Ver bandejas, asignarse tickets, responder, notas internas, cambiar estado/prioridad y resolver'],
            SupportPermission::MANAGE => ['Supervisar soporte', 'Reasignar, ver todos los tickets, cerrar o reabrir por excepción'],
            SupportPermission::REPORTS => ['Reportes de soporte', 'Ver y exportar reportes y la tabla de control de atención'],
            SupportPermission::SETTINGS => ['Configurar soporte', 'Categorías, campos adicionales, SLA, ventana de reapertura y plantillas'],
        ];

        foreach ($permissions as $name => [$title, $description]) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                [
                    'uuid' => (string) Str::uuid(),
                    'title' => $title,
                    'description' => $description,
                    'category' => 'Soporte',
                    'subcategory' => 'Tickets',
                ]
            );
        }

        $categories = [
            ['Error en la plataforma', [
                ['key' => 'screen', 'label' => 'Pantalla o sección donde ocurrió', 'type' => 'text', 'required' => true],
                ['key' => 'browser', 'label' => 'Navegador', 'type' => 'select', 'required' => false,
                    'options' => ['Chrome', 'Edge', 'Firefox', 'Safari', 'Otro']],
            ]],
            ['Duda sobre una DD', [
                ['key' => 'counterparty', 'label' => 'Código o nombre de la contraparte', 'type' => 'text', 'required' => false],
            ]],
            ['Acceso y usuarios', [
                ['key' => 'affected_email', 'label' => 'Correo del usuario afectado', 'type' => 'text', 'required' => true],
            ]],
            ['Facturación', [
                ['key' => 'invoice', 'label' => 'Número de factura o período', 'type' => 'text', 'required' => false],
            ]],
            ['Solicitud de mejora', [
                ['key' => 'process', 'label' => '¿Qué proceso mejoraría?', 'type' => 'text', 'required' => false],
            ]],
            ['Otro', null],
        ];

        foreach ($categories as $i => [$name, $fields]) {
            Category::firstOrCreate(
                ['name' => $name],
                ['active' => true, 'first_response_hours' => 4, 'form_fields' => $fields, 'sort_order' => $i]
            );
        }
    }
}
