<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('es_ES'); // Usar español para nombres más realistas
        
        // Obtener todos los usuarios disponibles para asignar
        $users = User::all();
        $userIds = $users->pluck('id')->toArray();
        
        // Ciudades españolas
        $ciudades = [
            'Madrid', 'Barcelona', 'Valencia', 'Sevilla', 'Bilbao', 'Málaga', 
            'Murcia', 'Palma', 'Las Palmas', 'Zaragoza', 'Alicante', 'Córdoba',
            'Valladolid', 'Vigo', 'Gijón', 'L\'Hospitalet', 'A Coruña', 'Granada',
            'Vitoria', 'Elche', 'Santa Cruz de Tenerife', 'Oviedo', 'Badalona',
            'Cartagena', 'Terrassa', 'Jerez de la Frontera', 'Sabadell', 'Móstoles',
            'Alcalá de Henares', 'Pamplona', 'Fuenlabrada', 'Almería', 'Leganés',
            'Santander', 'Castellón de la Plana', 'Burgos', 'Albacete', 'Getafe',
            'Salamanca', 'Huelva', 'Logroño', 'Badajoz', 'San Sebastián', 'León',
            'Cádiz', 'Tarragona', 'Lleida', 'Marbella', 'Dos Hermanas', 'Mataró',
            'Santa Coloma de Gramenet', 'Algeciras', 'Jaén', 'Ourense', 'Reus',
            'Torrelavega', 'El Puerto de Santa María', 'Alcoy', 'Ávila', 'Segovia',
            'Cuenca', 'Guadalajara', 'Huesca', 'Teruel', 'Soria', 'Palencia',
            'Zamora', 'Cáceres', 'Mérida', 'Ceuta', 'Melilla'
        ];
        
        // Nombres y apellidos españoles comunes
        $nombres = [
            'Antonio', 'Manuel', 'José', 'Francisco', 'David', 'Juan', 'José Antonio',
            'José Luis', 'Jesús', 'Carlos', 'Miguel', 'Rafael', 'Pedro', 'Ángel',
            'Pablo', 'Alejandro', 'Miguel Ángel', 'José Manuel', 'Fernando', 'Luis',
            'Sergio', 'Jorge', 'Alberto', 'Raúl', 'Enrique', 'Rubén', 'Iván',
            'Andrés', 'Joaquín', 'Santiago', 'Víctor', 'Eduardo', 'Roberto', 'Jaime',
            'Adrián', 'Daniel', 'Mario', 'Álvaro', 'Diego', 'Nicolás', 'Hugo',
            'María', 'Carmen', 'Josefa', 'Isabel', 'Ana María', 'María Pilar',
            'Laura', 'María Dolores', 'María Teresa', 'Ana', 'Cristina', 'María Ángeles',
            'Francisca', 'Antonia', 'Dolores', 'Pilar', 'María Carmen', 'Josefa María',
            'Lucía', 'María José', 'Paula', 'Sara', 'Carla', 'Elena', 'Raquel',
            'Marta', 'Natalia', 'Andrea', 'Sandra', 'Patricia', 'Rocío', 'Nerea',
            'Claudia', 'Alba', 'Noelia', 'Cristina', 'Lorena', 'Silvia', 'Beatriz',
            'Natalia', 'Marina', 'Verónica', 'Yolanda', 'Isabel', 'Monica', 'Rosa'
        ];
        
        $apellidos = [
            'García', 'González', 'Rodríguez', 'Fernández', 'López', 'Martínez',
            'Sánchez', 'Pérez', 'Gómez', 'Martín', 'Jiménez', 'Ruiz', 'Hernández',
            'Díaz', 'Moreno', 'Muñoz', 'Álvarez', 'Romero', 'Alonso', 'Gutiérrez',
            'Navarro', 'Torres', 'Domínguez', 'Vázquez', 'Ramos', 'Gil', 'Ramírez',
            'Serrano', 'Blanco', 'Suárez', 'Molina', 'Morales', 'Ortega', 'Delgado',
            'Castro', 'Ortiz', 'Rubio', 'Marín', 'Sanz', 'Iglesias', 'Medina',
            'Cortés', 'Garrido', 'Castillo', 'Santos', 'Lozano', 'Guerrero', 'Cano',
            'Prieto', 'Méndez', 'Cruz', 'Herrera', 'Peña', 'Flores', 'León',
            'Vargas', 'Campos', 'Vega', 'Fuentes', 'Carrasco', 'Cabrera', 'Reyes',
            'Calvo', 'Nieto', 'Aguilar', 'Pascual', 'Santana', 'Herrero', 'Montero',
            'Lara', 'Hidalgo', 'Giménez', 'Ibáñez', 'Ferrer', 'Duran', 'Santiago',
            'Benítez', 'Vargas', 'Mora', 'Vicente', 'Carmona', 'Crespo', 'Román',
            'Pastor', 'Soto', 'Sáez', 'Velasco', 'Moya', 'Soler', 'Parra', 'Esteban'
        ];
        
        $this->command->info('Creando 1000 contactos de ejemplo...');
        
        // Crear contactos en lotes para mejor rendimiento
        $batchSize = 100;
        $totalContacts = 1000;
        
        for ($i = 0; $i < $totalContacts; $i += $batchSize) {
            $contacts = [];
            
            for ($j = 0; $j < $batchSize && ($i + $j) < $totalContacts; $j++) {
                $nombre = $faker->randomElement($nombres);
                $apellido1 = $faker->randomElement($apellidos);
                $apellido2 = $faker->randomElement($apellidos);
                
                // Crear 1-3 correos electrónicos
                $numCorreos = $faker->numberBetween(1, 3);
                $correos = [];
                
                for ($k = 0; $k < $numCorreos; $k++) {
                    $correos[] = [
                        'correo' => $faker->unique()->safeEmail()
                    ];
                }
                
                $contacts[] = [
                    'nombre' => $nombre,
                    'apellidos' => $apellido1 . ' ' . $apellido2,
                    'telefono' => $faker->phoneNumber(),
                    'correos' => json_encode($correos),
                    'ciudad' => $faker->randomElement($ciudades),
                    'user_id' => !empty($userIds) ? $faker->randomElement($userIds) : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Contact::insert($contacts);
            $this->command->info("Creados " . min($batchSize, $totalContacts - $i) . " contactos (Total: " . min($i + $batchSize, $totalContacts) . "/$totalContacts)");
        }
        
        $this->command->info('¡1000 contactos creados exitosamente!');
    }
}
