<?php
require_once 'User.php';
require_once 'CetakLaporan.php';
require_once 'MataKuliah.php';

class Mahasiswa extends User implements CetakLaporan {
    // Encapsulation: property private
    private $jurusan;
    private $daftarNilai = []; // Array untuk menyimpan nilai (MataKuliah => Nilai Huruf)

    public function __construct($nim, $nama, $email, $jurusan) {
        parent::__construct($nim, $nama, $email); // Memanggil constructor parent
        $this->jurusan = $jurusan;
    }

    public function getRole() {
        return "Mahasiswa";
    }

    // Fitur: Input Nilai
    public function tambahNilai(MataKuliah $mk, $nilaiAngka) {
        $this->daftarNilai[] = [
            'mk' => $mk,
            'nilai' => $nilaiAngka
        ];
    }

    // Fitur: Hitung IPK
    public function resetNilai() {
        $this->daftarNilai = [];
    }
    public function hitungIPK() {
        if (empty($this->daftarNilai)) return 0;

        $totalBobot = 0;
        $totalSKS = 0;

        foreach ($this->daftarNilai as $data) {
            $sks = $data['mk']->getSks();
            $nilai = $data['nilai'];
            
            // Konversi nilai angka ke bobot
            $bobot = 0;
            if ($nilai >= 85) $bobot = 4.0; // A
            elseif ($nilai >= 70) $bobot = 3.0; // B
            elseif ($nilai >= 55) $bobot = 2.0; // C
            elseif ($nilai >= 40) $bobot = 1.0; // D
            else $bobot = 0.0; // E

            $totalBobot += ($bobot * $sks);
            $totalSKS += $sks;
        }

        return $totalSKS > 0 ? round($totalBobot / $totalSKS, 2) : 0;
    }

    // Polymorphism: Implementasi dari CetakLaporan (Cetak KHS)
    public function cetakLaporan() {
    $html = "<div class='glass-card p-8 border border-white/10 shadow-2xl relative overflow-hidden'>";
    $html .= "<div class='absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 blur-3xl rounded-full -mr-16 -mt-16'></div>";
    $html .= "<h3 class='text-xl font-bold mb-6 flex items-center gap-2'><span class='w-2 h-2 bg-indigo-500 rounded-full'></span> KHS Mahasiswa</h3>";
    $html .= "<div class='space-y-1 mb-6 text-sm'>";
    $html .= "<p class='text-slate-400'>Nama: <span class='text-white font-semibold'>{$this->nama}</span></p>";
    $html .= "<p class='text-slate-400'>NIM: <span class='text-white font-mono'>{$this->id}</span></p>";
    $html .= "</div>";
    
    $html .= "<div class='space-y-3'>";
    foreach ($this->daftarNilai as $data) {
        $mk = $data['mk'];
        $nilai = $data['nilai'];
        $huruf = $nilai >= 85 ? 'A' : ($nilai >= 70 ? 'B' : ($nilai >= 55 ? 'C' : ($nilai >= 40 ? 'D' : 'E')));
        $color = $huruf == 'A' ? 'text-emerald-400' : ($huruf == 'B' ? 'text-blue-400' : 'text-amber-400');
        
        $html .= "<div class='flex justify-between items-center p-3 bg-white/5 rounded-xl border border-white/5'>";
        $html .= "<div><p class='text-xs font-medium'>{$mk->getNamaMK()}</p><p class='text-[10px] text-slate-500'>{$mk->getSks()} SKS</p></div>";
        $html .= "<div class='text-right'><p class='font-bold {$color}'>{$huruf}</p><p class='text-[10px] text-slate-500'>{$nilai}</p></div>";
        $html .= "</div>";
    }
    $html .= "</div>";
    
    $ipk = $this->hitungIPK();
    $html .= "<div class='mt-8 pt-4 border-t border-white/10 flex justify-between items-end'>";
    $html .= "<div><p class='text-[10px] text-slate-500 uppercase tracking-widest font-bold'>Indeks Prestasi</p><p class='text-3xl font-black text-indigo-400'>{$ipk}</p></div>";
    $html .= "<div class='text-[10px] px-3 py-1 bg-indigo-500/20 text-indigo-300 rounded-full border border-indigo-500/30'>TERVERIFIKASI</div>";
    $html .= "</div></div>";

    return $html;
}
}
?>