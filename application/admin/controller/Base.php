<?php
namespace app\admin\controller;
use think\Controller;
class Base extends Controller
{
    protected function _initialize()
    {
        parent::_initialize();
        if (!isset($_SESSION['admin'])) {
            $this->redirect('/admin/User/login');
        }
    }
}
