<?php namespace std\ui\dataform\controls\controllers\main;

abstract class Xhr extends \Controller
{
    public $allow = self::XHR;

    /**
     * @var \std\ui\dataform\Form
     */
    protected $form;

    /**
     * @var \std\ui\dataform\Field
     */
    protected $field;

    /**
     * @var \std\ui\dataform\Control
     */
    protected $control;

    public function __create()
    {
        if ($data = _xj64($this->data('x'))) {
            $this->form = \std\ui\dataform($data['form_instance']);
            $this->field = $this->form->getField($data['field_name']);
            $this->control = $this->field->getControl($data['control_number']);
        }
    }
}
