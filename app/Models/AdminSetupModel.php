<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminSetupModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    public function findByUsername(string $username)
    {
        return $this->where('username', $username)
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    public function identityExists(string $email): bool
    {
        return db_connect()->table('auth_identities')
            ->where('type', 'email_password')
            ->where('secret', $email)
            ->countAllResults() > 0;
    }
}
