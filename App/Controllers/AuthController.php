<?php
namespace App\Controllers;
use App\Configuration;
use App\Models\Pouzivatel;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }
    public function login(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $meno = (string)$request->post('username');
            $heslo = (string)$request->post('password');
            if ($this->app->getAuthenticator()->login($meno, $heslo)) {
                return $this->redirect('?c=Home&a=index');
            }
            $message = 'Nesprávne meno alebo heslo.';
        }
        return $this->html(compact('message'));
    }
    public function register(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $meno = trim((string)$request->post('username'));
            $heslo = (string)$request->post('password');
            if ($meno === '' || strlen($meno) > 100 || strlen($heslo) < 6 || strlen($heslo) > 72 || str_contains($heslo, "\0")) {
                $message = 'Zadajte meno a heslo s dĺžkou 6 až 72 bajtov.';
            } elseif (Pouzivatel::getAll('meno = ?', [$meno])) {
                $message = 'Používateľské meno už existuje.';
            } else {
                $pouzivatel = new Pouzivatel();
                $pouzivatel->meno = $meno;
                $pouzivatel->heslo = password_hash($heslo, PASSWORD_DEFAULT);
                try {
                    $pouzivatel->save();
                    return $this->redirect(Configuration::LOGIN_URL);
                } catch (\Exception $e) {
                    $message = 'Účet sa nepodarilo vytvoriť.';
                }
            }
        }
        return $this->html(compact('message'));
    }
    public function logout(Request $request): Response
    {
        if ($request->isPost()) {
            $this->app->getAuthenticator()->logout();
        }
        return $this->redirect(Configuration::LOGIN_URL);
    }
}
