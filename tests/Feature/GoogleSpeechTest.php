<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GoogleSpeechTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        config([
            'dandan.tts.driver' => 'google',
            'dandan.tts.google.key' => 'g-key',
            'dandan.tts.google.voice' => 'he-IL-Chirp3-HD-Aoede',
        ]);
    }

    public function test_synthesizes_with_google_once_and_caches(): void
    {
        Http::fake(['texttospeech.googleapis.com/*' => Http::response(['audioContent' => base64_encode('MP3DATA')])]);

        $this->get('/tts?t='.urlencode('כמה זה 3 ועוד 4?'))
            ->assertOk()
            ->assertHeader('Content-Type', 'audio/mpeg');
        $second = $this->get('/tts?t='.urlencode('כמה זה 3 ועוד 4?'))->assertOk();
        $this->assertSame('MP3DATA', $second->getContent());

        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->hasHeader('X-Goog-Api-Key', 'g-key')
            && $request['voice']['languageCode'] === 'he-IL'
            && $request['voice']['name'] === 'he-IL-Chirp3-HD-Aoede'
            && $request['input']['text'] === 'כַּמָּה זֶה שלוש וְעוֹד ארבע?'
            && $request['audioConfig']['audioEncoding'] === 'MP3'
            && $request['audioConfig']['speakingRate'] === 1.0);
    }

    public function test_english_words_use_the_english_voice(): void
    {
        Http::fake(['texttospeech.googleapis.com/*' => Http::response(['audioContent' => base64_encode('EN')])]);

        $this->get('/tts?l=en&t='.urlencode('The letter B.'))->assertOk();
        // Hebrew text is refused on the English path, and English on the Hebrew path.
        $this->get('/tts?l=en&t='.urlencode('שלום'))->assertStatus(422);
        $this->get('/tts?t='.urlencode('cat'))->assertStatus(422);

        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['voice']['languageCode'] === 'en-US'
            && $request['voice']['name'] === 'en-US-Chirp3-HD-Aoede'
            && $request['input']['text'] === 'The letter B.'
            && $request['audioConfig']['speakingRate'] === 0.9);
    }

    public function test_google_error_returns_503(): void
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'API key not valid']], 400)]);

        $this->get('/tts?t='.urlencode('שלום'))->assertStatus(503);
        Storage::disk('local')->assertDirectoryEmpty('tts');
    }

    public function test_pages_share_the_google_voice(): void
    {
        $this->get('/kids')->assertInertia(fn (Assert $page) => $page->where('serverVoice', 'he-IL-Chirp3-HD-Aoede'));
    }

    public function test_missing_key_disables_server_speech(): void
    {
        config(['dandan.tts.google.key' => null]);

        $this->get('/tts?t='.urlencode('שלום'))->assertNotFound();
        $this->get('/kids')->assertInertia(fn (Assert $page) => $page->where('serverVoice', null));
    }

    public function test_voice_lab_can_pick_mode_and_voice(): void
    {
        Http::fake(['*' => Http::response(['audioContent' => base64_encode('MP3DATA')])]);

        $this->get('/tts?t='.urlencode('כמה זה 7?').'&m=digits&v=he-IL-Wavenet-B')->assertOk();
        $this->get('/tts?t='.urlencode('כמה זה 7?').'&m=nikud')->assertOk();

        Http::assertSent(fn ($r) => $r['voice']['name'] === 'he-IL-Wavenet-B' && $r['input']['text'] === 'כַּמָּה זֶה 7?');
        Http::assertSent(fn ($r) => $r['voice']['name'] === 'he-IL-Chirp3-HD-Aoede' && $r['input']['text'] === 'כַּמָּה זֶה שֶׁבַע?');
    }

    public function test_rejects_unknown_voice_or_mode(): void
    {
        Http::fake();

        $this->get('/tts?t='.urlencode('שלום').'&v=en-US-Evil')->assertStatus(422);
        $this->get('/tts?t='.urlencode('שלום').'&m=shout')->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_a_failing_voice_does_not_block_other_voices(): void
    {
        Http::fake(function ($request) {
            return $request['voice']['name'] === 'he-IL-Standard-D'
                ? Http::response(['error' => ['message' => 'voice not found']], 400)
                : Http::response(['audioContent' => base64_encode('MP3DATA')]);
        });

        $this->get('/tts?t='.urlencode('שלום').'&v=he-IL-Standard-D')->assertStatus(503);
        $this->get('/tts?t='.urlencode('שלום'))->assertOk();
    }

    public function test_speed_can_be_chosen_and_is_cached_separately(): void
    {
        Http::fake(['*' => Http::response(['audioContent' => base64_encode('MP3DATA')])]);

        $this->get('/tts?t='.urlencode('שלום').'&r=0.6')->assertOk();
        $this->get('/tts?t='.urlencode('שלום').'&r=1')->assertOk();
        $this->get('/tts?t='.urlencode('שלום').'&r=0.6')->assertOk();

        Http::assertSentCount(2);
        Http::assertSent(fn ($r) => $r['audioConfig']['speakingRate'] === 0.6);
        Http::assertSent(fn ($r) => $r['audioConfig']['speakingRate'] === 1.0);
    }

    public function test_rejects_speeds_outside_the_list(): void
    {
        Http::fake();

        $this->get('/tts?t='.urlencode('שלום').'&r=3')->assertStatus(422);
        $this->get('/tts?t='.urlencode('שלום').'&r=0.1')->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_vocalizing_can_be_switched_off_per_request(): void
    {
        Http::fake(['*' => Http::response(['audioContent' => base64_encode('MP3DATA')])]);

        $this->get('/tts?t='.urlencode('כמעט! עוד פעם').'&w=0')->assertOk();
        $this->get('/tts?t='.urlencode('כמעט! עוד פעם'))->assertOk();

        Http::assertSentCount(2);
        Http::assertSent(fn ($r) => $r['input']['text'] === 'כמעט! עוד פעם');
        Http::assertSent(fn ($r) => $r['input']['text'] === 'כִּמְעַט! עוֹד פַּעַם');
    }
}
