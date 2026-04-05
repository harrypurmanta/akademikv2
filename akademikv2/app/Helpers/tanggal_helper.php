<?php
if (!function_exists('tanggal_indonesia')) {
    function tanggal_indonesia($tgl, $tampil_hari = true)
    {
        // ❗ Validasi tanggal kosong / tidak valid
        if (
            empty($tgl) ||
            $tgl == '0000-00-00' ||
            $tgl == '0000-00-00 00:00:00'
        ) {
            return '-'; // atau bisa return ''
        }

        $nama_hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jum'at", "Sabtu");
        $nama_bulan = array(
            1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        );

        $tahun = substr($tgl, 0, 4);
        $bulan_index = (int)substr($tgl, 5, 2);
        $tanggal = substr($tgl, 8, 2);

        // ❗ Validasi bulan
        if ($bulan_index < 1 || $bulan_index > 12) {
            return '-';
        }

        $bulan = $nama_bulan[$bulan_index];

        $text = "";

        if ($tampil_hari) {
            $urutan_hari = date('w', mktime(0, 0, 0, $bulan_index, $tanggal, $tahun));
            $hari = $nama_hari[$urutan_hari];
            $text .= $hari . ", ";
        }

        $text .= $tanggal . " " . $bulan . " " . $tahun;

        return $text;
    }
}