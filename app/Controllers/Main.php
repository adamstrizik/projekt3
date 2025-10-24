<?php

namespace App\Controllers;
//cesta pro složku
use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
// nahrává třídy z BaseControlleru můžem volat její metody a proměné pokud nejsou privátní
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Main extends BaseController // basecontroller je rodič získává jeho vlastnosti
{
 public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger) // initController = construktor - vytváří instance a to je konkrétní objekt(jak vytvářet instance)
 {
    parent::initController($request, $response, $logger); // dostává vlastnosti od rodiče

}
    public function index()
    {
     echo view("main_page"); //vyvolává view
    }
    public function page2()
    {
echo view("main_page2");

    }
    public function page3()
    {
echo view("main_page3");

    }

    public function page4()
    {
echo view("main_page4");

    }
}