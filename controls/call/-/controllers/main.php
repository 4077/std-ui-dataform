<?php namespace std\ui\dataform\controls\call\controllers;

class Main extends \std\ui\dataform\controls\controllers\Main
{
    public function view()
    {
        $v = $this->v('|');

        $path = $this->data('path');
        $data = $this->data('data');

        $v->assign([
                       'CONTENT' => $this->_call([$path, $data])->ra([
                                                                         'form_instance' => $this->control->form->instance,
                                                                         'data_instance' => $this->control->dataInstance,
                                                                         'data_path'     => $this->control->dataPath,
                                                                     ])->perform()
                   ]);

        $this->css();

        return $v;
    }
}
