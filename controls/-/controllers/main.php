<?php namespace std\ui\dataform\controls\controllers;

abstract class Main extends \Controller
{
    public $xhrData;

    public $value;

    /**
     * @var \std\ui\dataform\Control
     */
    public $control;

    final public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    /**
     * @return \ewma\Views\View
     */
    abstract public function view();

    public function widget()
    {
        $args = func_get_args();

        $jqueryBuilder = $this->jquery(isset($args[0]) ? $args[0] : false);

        $params = array_slice($args, 1);

        if (isset($params[0]) && is_string($params[0])) {

        } else {
            $data = [
                '.w'              => [
                    'form' => $this->control->form->_w()
                ],
                '.payload'        => [
                    'x' => $this->xhrData
                ],
                'nodeInstanceMd5' => md5($this->control->fullDataPath),
                'updateOnSubmit'  => $this->control->settings('update_on_submit')
            ];

            if (isset($params[0])) {
                ra($data, $params[0]);
            }

            $params[0] = $data;
        }

        return call_user_func_array([$jqueryBuilder, 'widget'], $params);
    }

    public function successResponse()
    {

    }

    public function errorResponse()
    {

    }

    public function validate($value)
    {
        return true;
    }
}
