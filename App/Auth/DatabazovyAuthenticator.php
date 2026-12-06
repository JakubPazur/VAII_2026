<?php
namespace App\Auth;
use App\Models\Pouzivatel;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;
class DatabazovyAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $pouzivatel = Pouzivatel::getAll('meno = ?', [$username])[0] ?? null;
        if ($pouzivatel && password_verify($password, $pouzivatel->heslo)) {
            session_regenerate_id(true);
            return new Identita($pouzivatel->meno);
        }
        return null;
    }
}
