<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DoctorAICopilotTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_request_a_draft_for_own_appointment(): void
    {
        config(['services.openrouter.key' => 'test-key']);
        Http::fake(['https://openrouter.ai/*' => Http::response(['choices' => [['message' => ['content' => 'Näsag tarapyndan bildirilen şikaýat: kelle agyry.']]]], 200)]);

        $doctor = User::factory()->create(['role' => 'doctor']);
        $profile = DoctorProfile::factory()->create(['user_id' => $doctor->id]);
        $appointment = Appointment::factory()->create(['doctor_profile_id' => $profile->id, 'reason' => 'Kelle agyry']);
        Sanctum::actingAs($doctor);

        $this->postJson('/api/doctor/ai/summarize', ['appointment_id' => $appointment->id, 'language' => 'tk'])
            ->assertOk()->assertJsonPath('draft', 'Näsag tarapyndan bildirilen şikaýat: kelle agyry.');
    }

    public function test_doctor_cannot_summarize_another_doctors_appointment(): void
    {
        config(['services.openrouter.key' => 'test-key']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $otherDoctor = User::factory()->create(['role' => 'doctor']);
        $otherProfile = DoctorProfile::factory()->create(['user_id' => $otherDoctor->id]);
        $appointment = Appointment::factory()->create(['doctor_profile_id' => $otherProfile->id]);
        Sanctum::actingAs($doctor);

        $this->postJson('/api/doctor/ai/summarize', ['appointment_id' => $appointment->id])
            ->assertNotFound();
    }
}
