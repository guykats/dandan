<?php

namespace App\Speech;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Synthesizes speech with the Azure AI Speech REST API. */
class AzureSpeech implements SpeechSynthesizer
{
    public function __construct(
        private string $key,
        private string $region,
        private string $voice,
        private string $pitch,
        private string $englishVoice = 'en-US-AvaNeural',
    ) {}

    public static function fromConfig(): ?self
    {
        $config = config('dandan.tts.azure');

        if (empty($config['key']) || empty($config['region'])) {
            return null;
        }

        return new self($config['key'], $config['region'], $config['voice'], $config['pitch'], $config['voice_en'] ?? 'en-US-AvaNeural');
    }

    public function voice(): string
    {
        return $this->voice;
    }

    public function englishVoice(): string
    {
        return $this->englishVoice;
    }

    public function availableVoices(): array
    {
        return array_values(array_unique([$this->voice, 'he-IL-HilaNeural', 'he-IL-AvriNeural']));
    }

    /** Returns MP3 bytes. */
    public function synthesize(string $text, ?string $voice = null, float $rate = 1.0): string
    {
        $voice ??= $this->voice;
        // The language is the voice name's prefix, e.g. "he-IL" in "he-IL-HilaNeural".
        $lang = implode('-', array_slice(explode('-', $voice), 0, 2));
        $ssml = sprintf(
            '<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xml:lang="%s">'
            .'<voice name="%s"><prosody rate="%s" pitch="%s">%s</prosody></voice></speak>',
            htmlspecialchars($lang, ENT_XML1 | ENT_QUOTES),
            htmlspecialchars($voice, ENT_XML1 | ENT_QUOTES),
            // Azure takes the rate as a relative percentage, e.g. 0.8 -> "-20%".
            sprintf('%+d%%', (int) round(($rate - 1) * 100)),
            htmlspecialchars($this->pitch, ENT_XML1 | ENT_QUOTES),
            htmlspecialchars($text, ENT_XML1 | ENT_QUOTES),
        );

        $response = Http::withHeaders([
            'Ocp-Apim-Subscription-Key' => $this->key,
            'X-Microsoft-OutputFormat' => 'audio-24khz-48kbitrate-mono-mp3',
            'User-Agent' => 'dandan',
        ])
            ->withBody($ssml, 'application/ssml+xml')
            ->timeout(6)
            ->post("https://{$this->region}.tts.speech.microsoft.com/cognitiveservices/v1");

        if (! $response->successful() || $response->body() === '') {
            throw new RuntimeException("Azure TTS failed with status {$response->status()}");
        }

        return $response->body();
    }
}
