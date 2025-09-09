<?php

require_once 'ras.php';

class Hewan {
    private int $idjenis_hewan;
    private string $jenis_hewan;
    private array $ras = [];

    public function set_hewan(int $idjenis_hewan, string $jenis_hewan): void {
        $this->idjenis_hewan = $idjenis_hewan;
        $this->jenis_hewan = $jenis_hewan;
    }

    public function get_hewan(): array {
        $ras_all = [];
        foreach ($this->ras as $rs) {
            $ras_all[] = $rs->get_data();
        }
        return [
            'idjenis_hewan' => $this->idjenis_hewan,
            'jenis_hewan' => $this->jenis_hewan,
            'ras' => $ras_all,
        ];
    }


    public function set_ras(Ras $ras): void {
        $this->ras[] = $ras;
    }
}

?>