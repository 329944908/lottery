<?php
namespace app\admin\controller;
use think\Controller;
use think\Session;
class User extends Controller
{
    public function index()
    {
        return 'index';
    }
    public function login()
    {
        return $this->fetch();
    }
    public function doLogin()
    {
        $username = isset($_POST['username']) ? htmlspecialchars(trim($_POST['username']), ENT_QUOTES, 'UTF-8') : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        if (empty($username) || empty($password)) {
            $this->error('请输入用户名和密码', '/admin/User/login');
            return;
        }
        $admin_username = getenv('ADMIN_USERNAME') ?: 'admin';
        $admin_password = getenv('ADMIN_PASSWORD') ?: '';
        if (empty($admin_password)) {
            $this->error('管理员账号未配置', '/admin/User/login');
            return;
        }
        if ($username === $admin_username && password_verify($password, $admin_password)) {
            $_SESSION['admin'] = ['username' => $username];
            $this->success('登录成功', '/admin/Trophy/lists');
        } else {
            $this->error('用户名或密码错误', '/admin/User/login');
        }
    }
    public function logout()
    {
        Session::clear('admin');
        $this->success('注销成功', '/admin/User/login');
    }
}
