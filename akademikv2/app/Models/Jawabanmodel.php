<?php namespace App\Models;

use CodeIgniter\Model;

class jawabanmodel extends Model
{
    protected $table      = 'jawaban';
    protected $primaryKey = 'jawaban_id ';
    protected $allowedFields = ['jawaban_id','soal_id','jawaban_nm','status_cd','pilihan_nm','jawaban_img'];
    
    public function getjawAllJawaban() {
        return $this->db->table('jawaban a')
                        ->select('*')
                        ->join('soal b','b.soal_id=a.soal_id','right')
                        // ->orderby('b.no_soal','ASC')
                        ->where('a.status_cd','normal')
                        ->orderby('b.materi','ASC')
                        ->orderby('a.jawaban_id','ASC')
                        ->get();
    }

    public function getSoalByLevelMateri($level_id,$materi) {
        return $this->db->table('soal')
                        ->select('soal_id,no_soal')
                        ->where('status_cd','normal')
                        ->where('level_id',$level_id)
                        ->where('materi',$materi)
                        ->orderby('no_soal','ASC')
                        ->get();
    }

    public function getJawbanGroupMateri($level_id,$materi) {
        return $this->db->table('jawaban a')
                        ->select('*')
                        ->join('soal b','b.soal_id=a.soal_id','right')
                        ->join('level_soal c','c.level_id=b.level_id')
                        ->where('a.status_cd','normal')
                        ->where('b.level_id',$level_id)
                        ->where('b.materi',$materi)
                        ->orderby('b.materi','ASC')
                        ->orderby('a.jawaban_id','ASC')
                        ->get();
    }

    public function getJawabanBySoalid($soal_id) {
        return $this->db->table('jawaban a')
                        ->select('*')
                        ->join('soal b','b.soal_id=a.soal_id','left')
                        ->where('a.soal_id',$soal_id)
                        ->where('a.status_cd','normal')
                        ->get();
    }

    public function getJawabanByid($jawaban_id) {
        return $this->db->table('jawaban a')
                        ->join('soal b','b.soal_id=a.soal_id')
                        ->join('level_soal c','c.level_id=b.level_id')
                        ->select('*')
                        ->where('a.jawaban_id',$jawaban_id)
                        ->get();
    }

    public function simpanjawaban($data) {
        return $this->db->table('jawaban')
                 ->insert($data);
    }

    public function updatejawaban($jawaban_id,$data) {
        return $this->db->table('jawaban')
                        ->set($data)
                        ->where('jawaban_id',$jawaban_id)
                        ->update();
    }

    public function hapusjawaban($jawaban_id) {
        return $this->db->table('jawaban')
                        ->set('status_cd','nullified')
                        ->where('jawaban_id',$jawaban_id)
                        ->update();
    }

    public function hapusgambar($jawaban_id) {
        return $this->db->table('jawaban')
                        ->set('jawaban_img', NULL)
                        ->where('jawaban_id',$jawaban_id)
                        ->update();
    }
    
}
