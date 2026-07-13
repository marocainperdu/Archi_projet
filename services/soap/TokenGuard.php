<?php

namespace App\Soap;

use App\Model\Dao\TokenDao;
use SoapFault;

class TokenGuard
{
    public static function check(string $token): void
    {
        if (!(new TokenDao())->isValid($token)) {
            throw new SoapFault('Client', 'Jeton invalide ou révoqué.');
        }
    }
}
