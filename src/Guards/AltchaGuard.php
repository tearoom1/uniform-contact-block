<?php

namespace TearoomOne\UniformContactBlock\Guards;

use Akibeo\Altcha\Altcha;
use Uniform\Guards\Guard;

/**
 * Checks the ALTCHA widget's payload with the plugin akibeo/kirby-altcha.
 * A solution counts once; the field never ends up in an email.
 */
class AltchaGuard extends Guard
{
    public function perform()
    {
        $altcha  = Altcha::instance();
        $field   = $altcha->fieldName();
        $payload = kirby()->request()->body()->get($field);

        if ($altcha->verify(is_string($payload) ? $payload : '') === false) {
            $key = in_array($altcha->error(), ['expired', 'replay'], true) ? 'altchaExpired' : 'altcha';

            $this->reject(t('tearoom1.uniform-contact-block.' . $key), $field);
        }

        $this->form->forget($field);
    }
}
