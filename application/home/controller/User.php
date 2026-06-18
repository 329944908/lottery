<?php
namespace app\home\controller;
use think\Controller;
use think\Session;
class User extends Controller
{
    public function index()
    {
        return 'index';
    }
    public function reg()
    {
        return $this->fetch();
    }
    public function doReg()
    {
        if (!isset($_POST['email']) || !isset($_POST['password'])) {
            $this->error('请填写完整的注册信息', '/home/User/reg');
            return;
        }
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        if (empty($email) || empty($password)) {
            $this->error('邮箱和密码不能为空', '/home/User/reg');
            return;
        }
        $user = model('user');
        $exists = $user->where(array('email' => $email))->find();
        if ($exists) {
            $this->error('该邮箱已注册', '/home/User/reg');
            return;
        }
        $data = ([
            'email' => $email,
            'password' => $password,
        ]);
        $res = $user->insert($data);
        if ($res) {
            $this->success('', '/home/User/login');
        } else {
            $this->error('注册失败', '/home/User/reg');
        }
    }
    public function login()
    {
        return $this->fetch();
    }
    public function doLogin()
    {
        if (!isset($_GET['email']) || !isset($_GET['password'])) {
            $this->error('请填写邮箱和密码', '/home/User/login');
            return;
        }
        $email = trim($_GET['email']);
        $password = $_GET['password'];
        if (empty($email) || empty($password)) {
            $this->error('邮箱和密码不能为空', '/home/User/login');
            return;
        }
        $user = model('user');
        $data = $user->where(array('email' => $email))->find();
        if ($data) {
            $data = $data->toArray();
            if ($data['password'] == $password) {
                unset($data['password']);
                $_SESSION['me'] = $data;
                $this->success('', '/home/Index/index');
            } else {
                $this->error('密码错误', '/home/User/login');
            }
        } else {
            $this->error('该用户不存在', '/home/User/reg');
        }
    }
    public function logout()
    {
        $res = Session::clear('me');
        $this->success('注销成功', '/home/Index/index');
    }
    public function recharge(){
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->error('无效的用户ID', '/home/Index/index');
            return;
        }
        $id = intval($_GET['id']);
        $user = model('user');
        $user_id = $user->where(array('id' => $id))->value('id');
        if (!$user_id) {
            $this->error('用户不存在', '/home/Index/index');
            return;
        }
        $this->assign('user_id', $user_id);
        return $this->fetch();
    }
    public function doRecharge(){
        if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
            $this->error('无效的用户ID', '/home/Index/index');
            return;
        }
        if (!isset($_GET['cardNumber']) || empty($_GET['cardNumber'])) {
            $this->error('请输入充值卡号', '/home/Index/index');
            return;
        }
        if (!isset($_GET['cardPassword']) || empty($_GET['cardPassword'])) {
            $this->error('请输入充值卡密码', '/home/Index/index');
            return;
        }
        $user_id = intval($_GET['user_id']);
        $cardNumber = $_GET['cardNumber'];
        $cardPassword = $_GET['cardPassword'];
        $card = model('cards');
        $cardData = $card->where(array('cardNumber' => $cardNumber))->find();
        if (!$cardData) {
            $this->error('请输入有效的充值卡', '/home/Index/index');
            return;
        }
        $data = $cardData->toArray();
        if ($data['status'] != 1) {
            $this->error('该充值卡已失效', '/home/Index/index');
            return;
        }
        if ($data['cardPassword'] != $cardPassword) {
            $this->error('密码错误', '/home/Index/index');
            return;
        }
        $user = model('user');
        $res = $user->where(array('id' => $user_id))->setInc('times');
        if ($res) {
            $statusUpdate = $card->where(array('cardNumber' => $cardNumber))->setField('status', 0);
            if (!$statusUpdate) {
                $this->error('充值卡状态更新失败，请联系管理员', '/home/Index/index');
                return;
            }
            $this->success('充值成功', '/home/Index/index');
        } else {
            $this->error('充值失败', '/home/Index/index');
        }
    }
}