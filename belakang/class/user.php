<?php

require_once 'role.php';

class User {
    private int $iduser;
    private string $nama;
    private string $email;
    private string $password;
    private array $role = [];

    public function set_user(int $iduser, string $nama, string $email, string $password): void {
        $this->iduser = $iduser;
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
    }

    public function get_user(): array {
        $roles_all = [];
        foreach ($this->role as $r) {
            $roles_all[] = $r->get_data();
        }
        return [
            'iduser' => $this->iduser,
            'nama' => $this->nama,
            'email' => $this->email,
            'password' => $this->password,
            'role' => $roles_all,
        ];
    }


    public function set_role(Role $role): void {
        $this->role[] = $role;
    }

    public function get_role_aktif(): ?Role {
        foreach ($this->role as $r) {
            if ($r->get_status() == true) {
                return $r;
            }
        }
        return null;
    }
}

?>