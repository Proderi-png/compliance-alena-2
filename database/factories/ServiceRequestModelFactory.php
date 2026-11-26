<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProviderModel;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceRequestModel>
 */
class ServiceRequestModelFactory extends Factory
{
    // ================================
    // definition() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad, Vetting, Investigaciones, Análisis financiero
    // ================================
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type   =   ['Poligrafia', 'Estudio de seguridad', 'Vetting', 'Visita domiciliaria','Estudio de confiabilidad','Investigaciones','Análisis financiero'];
        $result =   ['Favorable','Desfavorable','Sin Definir','No reacción significativa de engaño','Reacción significativa de engaño','No opinion'];
        $status =   ['Pendiente','En proceso','Realizado','Visita domiciliaria agendada','Visita domiciliaria cancelada','Visita domiciliaria reprogramada','Poligrafia agendada','Poligrafia realizada','Poligrafia reprogramada','Cancelada','Cancelada por el cliente','Vetting realizado','No se presento'];
        $prov   =   ProviderModel::pluck('id')->toArray();
        return [
            'user_operador_id'      => User::first()->id, // Crea un usuario aleatorio o usa uno existente si hay
            'user_id'               => User::first()->id,
            'provider_id'           => $this->faker->randomElement($prov),
            'code'                  => $this->faker->unique()->bothify('???-####'),
            'type_service'          => $this->faker->randomElement(['Visita domiciliaria']),
            'name_of_the_evaluated' => $this->faker->name(),
            'identification_number' => $this->faker->randomNumber(8, true),
            'workstation'           => $this->faker->jobTitle(),
            'phone_1'               => $this->faker->phoneNumber(),
            'phone_2'               => $this->faker->phoneNumber(),
            'address'               => $this->faker->address(),
            'city'                  => $this->faker->city(),
            'customer_comment'      => $this->faker->paragraph(),
            'operador_comment'      => $this->faker->paragraph(),
            'supplier_comment'      => $this->faker->paragraph(),
            'formats' => json_encode([
                ['name' => 'Formato 1', 'url' => $this->faker->url()],
                ['name' => 'Formato 2', 'url' => $this->faker->url()]
            ]),
            'result' => $this->faker->randomElement(['Favorable','Desfavorable','Sin Definir']),
            'result_document'           => $this->faker->url(),
            'supplier_result_document'  => $this->faker->url(),
            'date_of_polygraphy'        => $this->faker->dateTimeBetween('-4 months', 'now'),
            'date_of_visit'             => $this->faker->dateTimeBetween('-4 months', 'now'),
            'num_fact_supplier'         => $this->faker->randomNumber(5, true),
            'num_fact'                  => $this->faker->randomNumber(5, true),
            'status_accounting'         => $this->faker->randomElement([
                'Facturado',
                'Pre-factura',
                'X facturar',
                ''
            ]),
            'status' => $this->faker->randomElement(['Pendiente','En proceso','Realizado','Cancelada','Visita domiciliaria agendada','Visita domiciliaria reprogramada']),
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-6 months', 'now')
        ];
    // ================================
    // FIN definition() — LEGACY
    // ================================
    }
}
