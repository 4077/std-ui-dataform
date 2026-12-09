<?php namespace std\ui\dataform\controllers;

class App extends \Controller
{
    public function preloadCss()
    {
        $this->css('controls/input~');
        $this->css('controls/switcher~');
        $this->css('controls/toggle~');
    }
}
