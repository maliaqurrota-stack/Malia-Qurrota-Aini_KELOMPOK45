<?php
class Donor
{
    public function __construct(
        public string $nama,
        public int $usia,
        public float $berat,
        public float $hb,
        public string $golongan
    ) {
    }

    public function ringkasan(): string
    {
        return $this->nama . ' (' . $this->golongan . ', ' . $this->usia . ' th)';
    }
}