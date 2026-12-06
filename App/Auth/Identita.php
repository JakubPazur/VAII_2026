<?php
namespace App\Auth;
use Framework\Core\IIdentity;
class Identita implements IIdentity
{
    public function __construct(private string $meno) {}
    public function getName(): string { return $this->meno; }
}
