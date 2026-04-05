<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Usersmodel;
use App\Models\Soalmodel;
use TCPDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Users extends BaseController
{
    protected $usersmodel;
    protected $soalmodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->usersmodel = new Usersmodel();
        $this->soalmodel = new Soalmodel();
        
	}


    public function profile() {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'users' => $this->usersmodel->getbynormal()->getResult()
            ];
            return view('front/users/profile',$data);
        } 
    }
}
