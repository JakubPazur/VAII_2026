<?php
namespace App\Models;
use Framework\Core\Model;
class Pouzivatel extends Model
{
    protected static ?string $tableName = 'pouzivatelia';
    public ?int $id = null;
    public string $meno = '';
    public string $heslo = '';
}
