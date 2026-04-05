<?php namespace App\Models;

use CodeIgniter\Model;

class levelmodel extends Model
{
    protected $table      = 'level_soal';
    protected $primaryKey = 'level_id ';
    protected $allowedFields = ['level_id','level_nm','group_id','petunjuk','video','status_cd'];
    
    public function getLevel() {
        return $this->db->table('level_soal a')
                        ->select('*')
                        ->join('materi b','b.materi_id=a.materi_id')
                        ->where('a.status_cd','normal')
                        ->get();
    }

    public function simpanlevel($data) {
        $this->db->table('level_soal')
                        ->insert($data);
        return $this->db->insertID();
    }
    public function getlevelByMateriId($materi_id) {
        return $this->db->table("level_soal")
                        ->select("*")
                        ->where("materi_id",$materi_id)
                        ->where('status_cd','normal')
                        ->get();    
    }

    public function getlevelById($level_id) {
        return $this->db->table("level_soal")
                        ->select("*")
                        ->where("level_id",$level_id)
                        ->get();
    }

    public function updatelevel($level_id,$data) {
        return $this->db->table('level_soal')
                        ->set($data)
                        ->where('level_id',$level_id)
                        ->update();
    }
}
