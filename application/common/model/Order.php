<?php
namespace app\common\model;
use think\Model;

class Order extends Model
{
    protected $resultSetType = 'collection';

    protected function initialize()
    {
        parent::initialize();
    }

    public function user()
    {
        return $this->belongsTo('User', 'id')->field('name');
    }

    public function trophy()
    {
        return $this->belongsTo('Trophy', 'id')->field('trophy_name');
    }
}
