<?php

namespace Tests\Feature\Coach;

use App\Models\Athlete;
use App\Models\Attendance;
use App\Models\Coach;
use App\Models\TrainingLocation;
use App\Models\TrainingSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeCoach(): Coach
    {
        $user = User::factory()->create(['role' => 'pelatih']);
        return Coach::create(['user_id' => $user->id]);
    }

    private function makeAthlete(?Coach $coach = null): Athlete
    {
        $user = User::factory()->create(['role' => 'atlet']);
        return Athlete::create([
            'user_id' => $user->id,
            'coach_id' => $coach?->id,
            'is_active' => true,
        ]);
    }

    private function loginAsCoach(Coach $coach): User
    {
        $user = $coach->user; // via relation
        $this->actingAs($user);
        return $user;
    }

    private function makeSession(Coach $coach, ?string $title = 'Latihan Pagi'): TrainingSession
    {
        $location = TrainingLocation::firstOrCreate(
            ['name' => 'Dojo Utama'],
            ['address' => 'Jl. Contoh 123', 'city' => 'Ambon']
        );

        return TrainingSession::create([
            'coach_id' => $coach->id,
            'location_id' => $location->id,
            'start_at' => Carbon::now(),
            'end_at' => null,
            'title' => $title,
            'notes' => null,
        ]);
    }

    public function test_non_coach_cannot_access_attendance_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('coach.attendances.index'))
            ->assertStatus(403);

        $coach = $this->makeCoach();
        $session = $this->makeSession($coach);

        $athleteUser = User::factory()->create(['role' => 'atlet']);
        $this->actingAs($athleteUser)
            ->get(route('coach.attendances.edit', $session))
            ->assertStatus(403);

        $this->actingAs($athleteUser)
            ->put(route('coach.attendances.update', $session), [
                'records' => [],
            ])
            ->assertStatus(403);
    }

    public function test_coach_can_view_index_page_and_json(): void
    {
        $coach = $this->makeCoach();
        $otherCoach = $this->makeCoach();
        $this->makeSession($coach, 'Sesi A');
        $this->makeSession($coach, 'Sesi B');
        $this->makeSession($otherCoach, 'Sesi Lain');

        $this->loginAsCoach($coach);
        $this->get(route('coach.attendances.index'))
            ->assertOk()
            ->assertSee('Kelola Kehadiran Atlet');

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('coach.attendances.index'))
            ->assertOk();

        $rows = $response->json('data');
        $this->assertIsArray($rows);
        $titles = array_map(fn ($r) => $r['title'] ?? null, $rows);
        $this->assertContains('Sesi A', $titles);
        $this->assertContains('Sesi B', $titles);
        $this->assertNotContains('Sesi Lain', $titles);
    }

    public function test_coach_can_view_edit_page_with_athletes_and_existing_attendance(): void
    {
        $coach = $this->makeCoach();
        $session = $this->makeSession($coach, 'Sesi Catat');
        $ath1 = $this->makeAthlete($coach);
        $ath2 = $this->makeAthlete($coach);
        // existing attendance for ath2
        Attendance::create([
            'training_session_id' => $session->id,
            'athlete_id' => $ath2->id,
            'status' => 'hadir',
            'remarks' => 'tepat waktu',
        ]);

        $this->loginAsCoach($coach);
        $this->get(route('coach.attendances.edit', $session))
            ->assertOk()
            ->assertSee('Catat Kehadiran Atlet')
            ->assertSee($ath1->user->name)
            ->assertSee($ath2->user->name);
    }

    public function test_coach_cannot_manage_session_of_another_coach(): void
    {
        $coach = $this->makeCoach();
        $otherCoach = $this->makeCoach();
        $sessionOther = $this->makeSession($otherCoach);

        $this->loginAsCoach($coach);
        $this->get(route('coach.attendances.edit', $sessionOther))
            ->assertStatus(403);
    }

    public function test_update_attendance_happy_path(): void
    {
        $coach = $this->makeCoach();
        $session = $this->makeSession($coach);
        $ath1 = $this->makeAthlete($coach);
        $ath2 = $this->makeAthlete($coach);

        $payload = [
            'records' => [
                ['athlete_id' => $ath1->id, 'status' => 'hadir', 'remarks' => 'on time'],
                ['athlete_id' => $ath2->id, 'status' => 'izin', 'remarks' => null],
            ],
        ];

        $this->loginAsCoach($coach);
        $this->from(route('coach.attendances.edit', $session))
            ->put(route('coach.attendances.update', $session), $payload)
            ->assertRedirect(route('coach.attendances.edit', $session))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'training_session_id' => $session->id,
            'athlete_id' => $ath1->id,
            'status' => 'hadir',
            'remarks' => 'on time',
        ]);
        $this->assertDatabaseHas('attendances', [
            'training_session_id' => $session->id,
            'athlete_id' => $ath2->id,
            'status' => 'izin',
        ]);
    }

    public function test_update_ignores_athletes_not_belonging_to_coach(): void
    {
        $coach = $this->makeCoach();
        $session = $this->makeSession($coach);
        $ath1 = $this->makeAthlete($coach);
        $otherCoach = $this->makeCoach();
        $foreignAth = $this->makeAthlete($otherCoach);

        $payload = [
            'records' => [
                ['athlete_id' => $ath1->id, 'status' => 'hadir'],
                ['athlete_id' => $foreignAth->id, 'status' => 'hadir'],
            ],
        ];

        $this->loginAsCoach($coach);
        $this->put(route('coach.attendances.update', $session), $payload)
            ->assertRedirect(route('coach.attendances.edit', $session))
            ->assertSessionHas('success');

        // own athlete created
        $this->assertDatabaseHas('attendances', [
            'training_session_id' => $session->id,
            'athlete_id' => $ath1->id,
            'status' => 'hadir',
        ]);
        // foreign athlete should not be created
        $this->assertDatabaseMissing('attendances', [
            'training_session_id' => $session->id,
            'athlete_id' => $foreignAth->id,
        ]);
    }

    public function test_update_validates_status_and_records(): void
    {
        $coach = $this->makeCoach();
        $session = $this->makeSession($coach);
        $ath1 = $this->makeAthlete($coach);

        // invalid status
        $this->loginAsCoach($coach);
        $this->from(route('coach.attendances.edit', $session))
            ->put(route('coach.attendances.update', $session), [
                'records' => [
                    ['athlete_id' => $ath1->id, 'status' => 'invalid'],
                ],
            ])
            ->assertSessionHasErrors(['records.0.status']);

        // missing records
        $this->from(route('coach.attendances.edit', $session))
            ->put(route('coach.attendances.update', $session), [])
            ->assertSessionHasErrors(['records']);
    }
}
