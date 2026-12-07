<?php

namespace Database\Seeders;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function (): void {
            foreach (['admin', 'employee', 'client'] as $name) {
                $email = $name.'@example.test';
                $user = User::firstOrCreate(
                    ['email' => $email],
                    User::factory()->raw(['name' => ucfirst($name), 'email' => $email]),
                );

                if ($user->wasRecentlyCreated) {
                    $user->roles()->attach(Role::where('name', $name)->firstOrFail());
                }
            }

            foreach (['upcoming' => 7, 'technology' => 14, 'past' => -7] as $key => $days) {
                Conference::firstOrCreate(
                    ['title' => __("demo.$key.title")],
                    Conference::factory()->raw([
                        'description' => __("demo.$key.description"),
                        'speakers' => __("demo.$key.speakers"),
                        'date' => now()->addDays($days)->toDateString(),
                        'address' => __("demo.$key.address"),
                    ]),
                );
            }
        });
    }
}
