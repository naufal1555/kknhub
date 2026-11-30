<?php

namespace Tests\Feature\Security;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class HttpsSecurityTest extends TestCase
{
    /**
     * Uji bahwa formulir login me-render atribut action dengan skema HTTPS
     * saat request diteruskan oleh reverse proxy (Render.com) dengan X-Forwarded-Proto: https.
     */
    public function test_login_page_renders_https_form_action_when_behind_https_reverse_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-For' => '203.0.113.195',
            'X-Forwarded-Port' => '443',
        ])->get('/login');

        $response->assertStatus(200);

        $content = $response->getContent();

        // Pastikan form action diawali dengan https://
        $this->assertMatchesRegularExpression(
            '/<form[^>]+action="https:\/\/[^"]+\/login"/',
            $content,
            'Form action pada halaman /login harus menggunakan skema https:// saat reverse proxy HTTPS aktif.'
        );

        // Pastikan tidak ada form action yang bocor dengan skema http://
        $this->assertDoesNotMatchRegularExpression(
            '/<form[^>]+action="http:\/\//',
            $content,
            'Tidak boleh ada form action dengan skema http:// yang memicu peringatan Insecure Form Submission.'
        );
    }

    /**
     * Uji bahwa formulir register me-render atribut action dengan skema HTTPS
     * saat request diteruskan oleh reverse proxy dengan X-Forwarded-Proto: https.
     */
    public function test_register_page_renders_https_form_action_when_behind_https_reverse_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-For' => '203.0.113.195',
            'X-Forwarded-Port' => '443',
        ])->get('/register');

        $response->assertStatus(200);

        $content = $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<form[^>]+action="https:\/\/[^"]+\/register"/',
            $content,
            'Form action pada halaman /register harus menggunakan skema https://.'
        );
    }

    /**
     * Uji bahwa URL::forceScheme('https') memastikan helper route() selalu menggunakan https://.
     */
    public function test_route_helper_generates_https_scheme_when_forced(): void
    {
        URL::forceScheme('https');

        $this->assertStringStartsWith('https://', route('login'));
        $this->assertStringStartsWith('https://', route('register'));
        $this->assertStringStartsWith('https://', route('catalog.index'));
    }
}
