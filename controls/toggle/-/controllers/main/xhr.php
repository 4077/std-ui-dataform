<?php namespace std\ui\dataform\controls\toggle\controllers\main;

class Xhr extends \std\ui\dataform\controls\controllers\main\Xhr
{
    public $allow = self::XHR;

    public function toggle()
    {
        $this->control->update(!$this->control->value());
    }
}
