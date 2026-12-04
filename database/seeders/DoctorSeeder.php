<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Смирнова Анна Сергеевна', 'specialization' => 'Терапевт'],
            ['name' => 'Кузнецов Дмитрий Олегович', 'specialization' => 'Стоматолог'],
            ['name' => 'Попова Елена Викторовна', 'specialization' => 'Дерматолог'],
            ['name' => 'Соколов Михаил Андреевич', 'specialization' => 'Невролог'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::firstOrCreate($doctor);
        }
    }
}
