<?php

namespace Database\Seeders;

use App\Models\Flight;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $createPost    = Permission::findOrCreate('createPost', 'web');
        $updatePost    = Permission::findOrCreate('updatePost', 'web');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost', 'web');

        Role::findOrCreate('author', 'web')->syncPermissions([$createPost, $updateOwnPost]);

        $adminNew = [
            'flights.manage',
            'manageFilters',
            'users.manage',
            'stats.view',
            'tickets.view-all',
        ];
        $passengerNew = [
            'tickets.buy',
            'tickets.view-own',
        ];

        foreach (array_merge($adminNew, $passengerNew) as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate('admin', 'web')->syncPermissions(
            array_merge(['createPost', 'updatePost', 'updateOwnPost'], $adminNew)
        );

        Role::findOrCreate('passenger', 'web')->syncPermissions($passengerNew);

        $users = [
            'admin@skyticket.test'  => ['Адміністратор', 'admin'],
            'olena@skyticket.test'  => ['Олена Шевчук', 'passenger'],
            'petro@skyticket.test'  => ['Петро Мельник', 'passenger'],
        ];

        foreach ($users as $email => [$name, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'email_verified_at' => now()]
            )->syncRoles([$role]);
        }

        $date = now()->addDays(10)->toDateString();
        Flight::updateOrCreate(
            ['departure_airport' => 'Бориспіль', 'arrival_airport' => 'Шопен', 'departure_time' => '07:40:00'],
            ['aircraft_model' => 'Боїнг 737-800', 'departure_date' => $date,
                'arrival_date' => $date, 'arrival_time' => '09:00:00']
        );

        $prices  = [2400, 3600, 9800];
        $tariffs = Tariff::orderBy('id')->get();
        Flight::doesntHave('tariffs')->get()->each(function (Flight $flight) use ($tariffs, $prices) {
            $flight->tariffs()->sync(
                $tariffs->values()->mapWithKeys(fn ($t, $i) => [$t->id => ['price' => $prices[$i] ?? 5000]])->all()
            );
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
