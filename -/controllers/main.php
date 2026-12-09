<?php namespace std\ui\dataform\controllers;

class Main extends \Controller
{
    /**
     * @var \std\ui\dataform\Form
     */
    private $form;

    public function __create()
    {
        $this->form = \std\ui\dataform($this->_instance(), $this->data);
    }

    public function reload()
    {
        $this->form->reload();
    }

    public function view()
    {
        return $this->form->view();
    }

    public function getFields()
    {
        return $this->form->getFields();
    }
}
