<?php

namespace TearoomOne\UniformContactBlock\Tests;

use Akibeo\Altcha\Altcha;
use Kirby\Email\Email;

class CaptchaTest extends TestCase
{
    protected function requireAltcha(): void
    {
        if (class_exists(Altcha::class) === false) {
            $this->markTestSkipped('akibeo/kirby-altcha is not installed');
        }
    }

    /**
     * Solves a challenge the way the widget does: tries every counter
     * until the derived key starts with the challenge's key prefix
     */
    protected function altchaPayload(): string
    {
        $challenge = Altcha::instance()->createChallenge();
        $solver = new class (\Kirby\Cms\App::instance()) extends Altcha {
            public static function key(array $parameters, int $counter): string
            {
                return bin2hex(static::deriveKey($parameters, $counter));
            }
        };

        for ($counter = 0; $counter < 100; $counter++) {
            $key = $solver::key($challenge['parameters'], $counter);

            if (str_starts_with($key, $challenge['parameters']['keyPrefix'])) {
                return base64_encode(json_encode([
                    'challenge' => $challenge,
                    'solution' => ['counter' => $counter, 'derivedKey' => $key],
                ]));
            }
        }

        $this->fail('No solution found');
    }

    protected function altchaOptions(array $altcha = []): array
    {
        return [
            'tearoom1.uniform-contact-block' => ['captcha' => 'altcha'],
            'akibeo.altcha' => ['secret' => str_repeat('test-secret-', 4), 'cost' => 10, 'counter' => [5, 20], ...$altcha],
        ];
    }

    public function testTheCaptchaCanBeTurnedOff(): void
    {
        [, $code] = $this->submit($this->validMessage(), ['tearoom1.uniform-contact-block' => ['captcha' => false]], null);

        $this->assertSame(200, $code);
        $this->assertCount(2, Email::$emails);
    }

    public function testAnUnknownCaptchaSendsNothing(): void
    {
        [$messages, $code] = $this->submit($this->validMessage(), ['tearoom1.uniform-contact-block' => ['captcha' => 'puzzle']]);

        $this->assertSame(500, $code);
        $this->assertArrayHasKey('captcha', $messages);
        $this->assertSame([], Email::$emails);
    }

    public function testAMissingAltchaPluginSendsNothing(): void
    {
        if (class_exists(Altcha::class)) {
            $this->markTestSkipped('akibeo/kirby-altcha is installed');
        }

        [$messages, $code] = $this->submit($this->validMessage(), ['tearoom1.uniform-contact-block' => ['captcha' => 'altcha']]);

        $this->assertSame(500, $code);
        $this->assertStringContainsString('cannot be sent right now', $messages['captcha'][0]);
        $this->assertSame([], Email::$emails);
    }

    public function testAltchaAcceptsASolvedChallenge(): void
    {
        $this->requireAltcha();

        $this->app($this->altchaOptions());
        [, $code] = $this->submit([...$this->validMessage(), 'altcha' => $this->altchaPayload()], $this->altchaOptions(), null);

        $this->assertSame(200, $code);
        $this->assertCount(2, Email::$emails);
    }

    public function testAltchaRejectsAFormWithoutSolution(): void
    {
        $this->requireAltcha();

        [$messages, $code] = $this->submit($this->validMessage(), $this->altchaOptions(), null);

        $this->assertSame(400, $code);
        $this->assertArrayHasKey('altcha', $messages);
        $this->assertSame([], Email::$emails);
    }

    public function testAMissingAltchaSecretSendsNothing(): void
    {
        $this->requireAltcha();

        [$messages, $code] = $this->submit($this->validMessage(), $this->altchaOptions(['secret' => 'short']), null);

        $this->assertSame(500, $code);
        $this->assertArrayHasKey('captcha', $messages);
        $this->assertSame([], Email::$emails);
    }

    public function testAltchaAcceptsASolutionOnce(): void
    {
        $this->requireAltcha();

        $this->app($this->altchaOptions());
        $payload = $this->altchaPayload();

        [, $code] = $this->submit([...$this->validMessage(), 'altcha' => $payload], $this->altchaOptions(), null);
        $this->assertSame(200, $code);

        // the next submission opens the same session file
        \Kirby\Cms\App::instance()->session()->commit();

        [$messages, $code] = $this->submit([...$this->validMessage(), 'altcha' => $payload], $this->altchaOptions(), null);
        $this->assertSame(400, $code);
        $this->assertSame(['The check has expired. Please confirm again that you are not a robot.'], $messages['altcha']);
    }
}
