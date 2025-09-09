<?php

class Role{
    private int $idrole;
    private string $nama_role;
    private bool $status;

    public function set_role(int $idrole, string $nama_role, bool $status): void {
        $this->idrole = $idrole;
        $this->nama_role = $nama_role;
        $this->status = $status;
    }

    public function get_data(): array {
        return [
            'idrole' => $this->idrole,
            'nama_role' => $this->nama_role,
            'status' => $this->status
        ];
    }

    public function get_status(): bool {
        return $this->status;
    }
}

?>