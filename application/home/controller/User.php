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
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('请输入有效的邮箱地址', '/home/User/reg');
            return;
        }
        if (empty($password) || strlen($password) < 6) {
            $this->error('密码长度不能少于6位', '/home/User/reg');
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
            'password' => password_hash($password, PASSWORD_DEFAULT),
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
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('请输入有效的邮箱地址', '/home/User/login');
            return;
        }
        if (empty($password)) {
            $this->error('请输入密码', '/home/User/login');
            return;
        }
        $user = model('user');
        $data = $user->where(array('email' => $email))->find();
        if ($data) {
            $data = $data->toArray();
            if (password_verify($password, $data['password'])) {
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
    public function recharge()
    {
        if (!isset($_SESSION['me'])) {
            $this->error('请先登录', '/home/User/login');
            return;
        }
        $user_id = intval($_SESSION['me']['id']);
        $user = model('user');
        $user_id = $user->where(array('id' => $user_id))->value('id');
        if (!$user_id) {
            $this->error('用户不存在', '/home/User/login');
            return;
        }
        $this->assign('user_id', $user_id);
        return $this->fetch();
    }
    public function doRecharge()
    {
        if (!isset($_SESSION['me'])) {
            $this->error('请先登录', '/home/User/login');
            return;
        }
        $user_id = intval($_SESSION['me']['id']);
        $cardNumber = isset($_POST['cardNumber']) ? htmlspecialchars(trim($_POST['cardNumber']), ENT_QUOTES, 'UTF-8') : '';
        $cardPassword = isset($_POST['cardPassword']) ? htmlspecialchars(trim($_POST['cardPassword']), ENT_QUOTES, 'UTF-8') : '';
        if (empty($cardNumber) || empty($cardPassword)) {
            $this->error('请输入卡号和密码', '/home/Index/index');
            return;
        }
        $card = model('cards');
        $cardData = $card->where(array('cardNumber' => $cardNumber))->find();
        if (!$cardData) {
            $this->error('请输入有效的充值卡', '/home/Index/index');
            return;
        }
        $data = $cardData->toArray();
        if ($data['status'] == 1) {
            if ($data['cardPassword'] == $cardPassword) {
                $user = model('user');
                $res = $user->where(array('id' => $user_id))->setInc('times');
                if ($res) {
                    $card->where(array('cardNumber' => $cardNumber))->setField('status', 0);
                    $this->success('充值成功', '/home/Index/index');
                } else {
                    $this->error('充值失败', '/home/Index/index');
                }
            } else {
                $this->error('密码错误', '/home/Index/index');
            }
        } else {
            $this->error('该充值卡已失效', '/home/Index/index');
        }
    }
}
