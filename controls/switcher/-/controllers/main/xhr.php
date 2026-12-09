<?php namespace std\ui\dataform\controls\switcher\controllers\main;

class Xhr extends \std\ui\dataform\controls\controllers\main\Xhr
{
    public $allow = self::XHR;

    public function switch()
    {
        $value = _j64($this->data('value'));

        if (null !== $value) {
            $this->control->update($value);
        }
    }
}
