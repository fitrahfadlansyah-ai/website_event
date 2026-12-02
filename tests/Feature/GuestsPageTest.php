<?php

namespace Tests\Feature;

use Tests\TestCase;

class GuestsPageTest extends TestCase
{
    public function test_guests_page_only_renders_the_special_guests_section(): void
    {
        $response = $this->get('/guests');

        $response
            ->assertOk()
            ->assertSee('SPECIAL GUESTS')
            ->assertSee('Bintang Tamu')
            ->assertSee('Cari Bintang Tamu')
            ->assertSee('Windah Basudara')
            // Section milik Home tidak boleh ikut termuat.
            ->assertDontSee('Empat Arena', false)
            ->assertDontSee('Satu Ekosistem', false)
            ->assertDontSee('Semua Misi Dalam Satu Papan', false)
            ->assertDontSee('Pendaftaran', false)
            ->assertDontSee('Distribusi Tiket', false)
            ->assertDontSee('Hari Event', false)
            ->assertDontSee('game-detail-modal', false);
    }

    public function test_guests_page_keeps_the_navigation_and_the_footer(): void
    {
        $response = $this->get('/guests');

        $response
            ->assertOk()
            ->assertSee('Esports Event Hub')
            ->assertSee('Cabang Game')
            ->assertSee('Siap Masuk Arena?', false);
    }

    public function test_guests_page_navigation_points_back_to_the_home_sections(): void
    {
        $home = route('home');

        $this->get('/guests')
            ->assertOk()
            ->assertSee($home.'#home', false)
            ->assertSee($home.'#games', false)
            ->assertSee($home.'#rundown', false)
            ->assertSee($home.'#cek-tiket', false)
            ->assertSee(route('guests'), false);
    }

    public function test_guest_cards_link_to_each_guest_instagram_in_a_new_tab(): void
    {
        $response = $this->get('/guests');

        $response
            ->assertOk()
            ->assertSee('https://www.instagram.com/windahbasudara/', false)
            ->assertSee('https://www.instagram.com/miawaug/', false)
            ->assertSee('https://www.instagram.com/aldeantg/', false)
            ->assertSee('https://www.instagram.com/luthfihalimawan/', false)
            ->assertSee('https://www.instagram.com/set1awanade/', false)
            ->assertSee('https://www.instagram.com/aanin.dithaa/', false)
            ->assertSee('https://www.instagram.com/nastasiadeline/', false)
            ->assertSee('https://www.instagram.com/ybrap/', false)
            ->assertSee('https://www.instagram.com/asteriskk6/', false)
            ->assertSee('https://www.instagram.com/xccuratevlr/', false)
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_home_page_still_contains_the_game_stage_and_mission_board_sections(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Empat Arena', false)
            ->assertSee('Satu Ekosistem', false)
            ->assertSee('Semua Misi Dalam Satu Papan', false)
            ->assertSee('Pendaftaran')
            ->assertSee('Distribusi Tiket')
            ->assertSee('Hari Event');
    }
}
