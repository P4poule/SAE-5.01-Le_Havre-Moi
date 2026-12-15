<?php

namespace App\Models;

use CodeIgniter\Model;

class UtilisateurModel extends Model
{
    protected $table         = 'utilisateurs';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nom', 'email', 'mot_de_passe'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';
}