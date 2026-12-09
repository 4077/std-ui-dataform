<?php namespace std\ui\dataform\controllers;

class Data extends \Controller
{
    public function __create()
    {
        $d = &$this->d('|');

        if ($this->data) {
            $d = $this->data;
        } else {
            $this->data = $d;
        }
    }
}
