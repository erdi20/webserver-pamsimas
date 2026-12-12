<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Models\Msistem;
use App\Models\Mlog;
use App\Models\Msi933;
use App\Models\Mme776;
use App\Models\Mle409;
use App\Models\Mfo110;
use App\Models\Mka556;
use App\Models\Mdr699;
use App\Models\Mak755;
use App\Models\Mpe190;
use App\Models\Msa340;
use App\Models\Mta231;
use App\Models\Mtr980;
use App\Models\Mba234;
use App\Models\Mco901;
use App\Models\Mde990;
use App\Models\Mfa210;
use App\Models\Mjt087;
use App\Models\Mpe109;
use App\Models\Mok089;
use App\Models\Mpe199;
use App\Models\PelangganModel;
use App\Models\Madminlaporan;
use App\Models\Mapipetugas;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ["custom_function","url","redirect"];

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
        $this->encrypter = \Config\Services::encrypter();
        $this->session = \Config\Services::session();
        $this->msistem = new Msistem();
        $this->mlog = new Mlog();
        $this->msi933 = new Msi933();
        $this->mme776 = new Mme776();
        $this->mle409 = new Mle409();
        $this->mfo110 = new Mfo110();
        $this->mka556 = new Mka556();
        $this->mdr699 = new Mdr699();
        $this->mak755 = new Mak755();
        $this->mpe190 = new Mpe190();
        $this->msa340 = new Msa340();
        $this->mta231 = new Mta231();
        $this->mtr980 = new Mtr980();
        $this->mba234 = new Mba234();
        $this->mco901 = new Mco901();
        $this->mde990 = new Mde990();
        $this->mfa210 = new Mfa210();
        $this->mjt087 = new Mjt087();
        $this->mpe109 = new Mpe109();
        $this->mok089 = new Mok089();
      	$this->mpe199 = new Mpe199();
      	$this->pelangganmodel = new PelangganModel();
        $this->madminlaporan = new Madminlaporan();
$this->mapipetugas = new Mapipetugas();
    }

    public function CekLogin(){
        helper("custom_function");
        $this->mlog = new Mlog();
        //------------------------------------
        $dtl = IdLogin2();
        $status = false;
        if($dtl != ""){
            $dtlogin = $this->mlog->CekLogin($dtl[0], $dtl[1]);
            if(is_array($dtlogin)){
                if(count($dtlogin)>0){
                    $status = true;
                }
            }
        }
        return $status ? [$status, $dtlogin] : [$status];
    }

    public function CekLogin2($jenis, $idform){
        helper("custom_function");
        $this->mlog = new Mlog();
        //------------------------------------
        $dtl = IdLogin2();
        $status = false;
        if($dtl != ""){
            $dtlogin = $this->mlog->CekLogin($dtl[0], $dtl[1]);
            if(is_array($dtlogin)){
                if(count($dtlogin)>0){
                    if($jenis == "dashboard"){$idsistem_sistem = $idform;}
                    else{
                        $dataform = $this->mlog->CekSistem($idform);
                        if(is_array($dataform)){
                            if(count($dataform)>0){
                                foreach($dataform as $cx){
                                    $idsistem_sistem = $cx->id_sistem;
                                }
                            }
                        }
                    }
                    $idsistem_user = [];
                    foreach($dtlogin as $dl){
                        $idlevel = $dl->id_level;
                        array_push($idsistem_user, $dl->id_sistem);
                    }
                    if(array_search($idsistem_sistem, $idsistem_user) !== false){
                        $status = true;
                        $dtmenu = $this->mlog->CekMenu($idsistem_sistem, $idlevel);
                        $dtform = $this->mlog->CekForm($idsistem_sistem, $idlevel);
                        $idform_user = [];
                        $akses_user = [];
                        if(is_array($dtform)){
                            if(count($dtform)>0){
                                foreach($dtform as $dx){
                                    array_push($idform_user, $dx->id_form);
                                    if($dx->id_form == $idform){
                                        array_push($akses_user, $dx->akses);
                                    }
                                }
                                $ids = $idsistem_sistem;
                                $idf = $idform;
                                $akses = "";
                                if($jenis == "dashboard"){$hal = $idsistem_sistem;}
                                else{
                                    $akses = $akses_user[0];
                                    if(array_search($idform, $idform_user) !== false){
                                        $hal = $idform;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return $status ? [$status, $dtlogin, $akses, $dtmenu, $dtform, $ids, $idf, $hal] : [$status, "", ""];
    }
}
