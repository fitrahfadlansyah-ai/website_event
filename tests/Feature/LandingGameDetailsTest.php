<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingGameDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_uses_complete_fallback_catalog_when_database_is_empty(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Empat Arena.', false)
            ->assertSee('Satu Ekosistem.', false)
            ->assertSee('game-detail-modal')
            ->assertSee('5v5 Tactical FPS')
            ->assertSee('Squad Battle Royale')
            ->assertSee('Lihat Detail')
            ->assertSee('Cek Tiket / Undangan');
    }

    public function test_landing_page_uses_database_event_details_for_the_related_game(): void
    {
        $game = Game::query()->create([
            'name' => 'Valorant',
            'slug' => 'valorant',
            'description' => 'Deskripsi katalog Valorant yang dinamis.',
            'is_active' => true,
        ]);

        Event::query()->create([
            'game_id' => $game->id,
            'name' => 'Valorant Jakarta Cup 2026',
            'description' => 'Event publik yang dibuat dari panel admin.',
            'venue' => 'Arena Utama Jakarta',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(6),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 120,
            'status' => EventStatus::Published,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Valorant Jakarta Cup 2026')
            ->assertSee('Arena Utama Jakarta')
            ->assertSee('Database Laravel')
            ->assertSee('Buka Detail Event');
    }
}
