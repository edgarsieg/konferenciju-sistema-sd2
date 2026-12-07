<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sd2WorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_assigns_only_the_client_role_and_allows_login_and_logout(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        $this->post(route('register.store'), [
            'name' => 'New',
            'surname' => 'Client',
            'email' => 'new@example.test',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
            'role' => 'admin',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame(['client'], $user->roles()->pluck('name')->all());
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'incorrect'])
            ->assertSessionHasErrors('email');

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'test-password'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_clients_and_employees_share_the_list_but_have_different_permissions(): void
    {
        $client = $this->createUserWithRole('client');
        $employee = $this->createUserWithRole('employee');
        $upcoming = Conference::factory()->create(['title' => 'Upcoming conference']);
        $past = Conference::factory()->create([
            'title' => 'Past conference',
            'date' => now()->subDay()->toDateString(),
        ]);

        $this->get(route('conferences.index'))->assertRedirect(route('login'));

        $this->actingAs($client)->get(route('conferences.index'))
            ->assertOk()->assertViewIs('conferences.index')
            ->assertSee($upcoming->title)->assertDontSee($past->title);

        $this->get(route('conferences.show', $past))->assertNotFound();
        $this->post(route('conferences.register', $past))->assertNotFound();
        $this->get(route('admin.users.index'))->assertForbidden();

        $registrationUrl = route('conferences.register', $upcoming);
        $this->post($registrationUrl)->assertRedirect(route('conferences.show', $upcoming));
        $this->post($registrationUrl)->assertRedirect(route('conferences.show', $upcoming));
        $this->assertDatabaseCount('users_conferences', 1);

        $this->get(route('conferences.show', $upcoming))->assertOk()
            ->assertSee(__('messages.already_registered'))->assertDontSee($client->email);

        $this->actingAs($employee)->get(route('conferences.index'))
            ->assertOk()->assertViewIs('conferences.index')
            ->assertSee($past->title)->assertDontSee(route('admin.conferences.create'));

        $this->get(route('conferences.show', $upcoming))
            ->assertOk()->assertSee($client->email);
        $this->post($registrationUrl)->assertForbidden();
        $this->delete(route('admin.conferences.destroy', $upcoming))->assertForbidden();
    }

    public function test_admin_can_manage_conferences_and_update_user_names(): void
    {
        $admin = $this->createUserWithRole('admin');
        $client = $this->createUserWithRole('client');

        $this->actingAs($admin)->get(route('admin.conferences.create'))->assertOk();

        $data = [
            'title' => 'New conference',
            'description' => 'A conference description',
            'speakers' => 'Speaker Name',
            'date' => now()->addDay()->toDateString(),
            'time' => '10:00',
            'address' => 'Conference address',
        ];

        $storeUrl = route('admin.conferences.store');
        $this->post($storeUrl, [...$data, 'time' => 'invalid'])->assertSessionHasErrors('time');
        $this->post($storeUrl, $data)->assertRedirect(route('conferences.index'));

        $conference = Conference::where('title', $data['title'])->firstOrFail();

        $this->get(route('conferences.index'))->assertOk()->assertSee($conference->title);
        $this->get(route('admin.conferences.edit', $conference))->assertOk();
        $this->put(route('admin.conferences.update', $conference), [...$data, 'title' => 'Updated conference'])
            ->assertRedirect(route('conferences.index'));
        $this->assertSame('Updated conference', $conference->fresh()->title);

        $conference->users()->attach($client);
        $this->delete(route('admin.conferences.destroy', $conference))->assertRedirect(route('conferences.index'));
        $this->assertModelMissing($conference);
        $this->assertDatabaseCount('users_conferences', 0);

        $past = Conference::factory()->create(['date' => now()->subDay()->toDateString()]);
        $this->delete(route('admin.conferences.destroy', $past))->assertSessionHas('error');
        $this->assertModelExists($past);

        $this->get(route('admin.users.index'))->assertOk()->assertSee($client->email);
        $this->get(route('admin.users.edit', $client))->assertOk();
        $this->put(route('admin.users.update', $client), [
            'name' => 'Updated',
            'surname' => 'Name',
            'email' => 'other@example.test',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $client->id,
            'name' => 'Updated',
            'surname' => 'Name',
            'email' => $client->email,
        ]);
    }

    public function test_demo_seeder_creates_the_documented_accounts_once(): void
    {
        $this->seed();
        $this->seed();

        foreach (['admin', 'employee', 'client'] as $role) {
            $user = User::where('email', $role.'@example.test')->firstOrFail();
            $this->assertTrue($user->hasRole($role));
            $this->assertCredentials(['email' => $user->email, 'password' => 'password']);
        }

        $this->assertDatabaseCount('users', 3);
    }


    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->firstOrFail());

        return $user;
    }
}
