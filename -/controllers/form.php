<?php namespace std\ui\dataform\controllers;

class Form extends \Controller
{
    /**
     * @var \std\ui\dataform\Form
     */
    private $form;

    public function __create()
    {
        $this->form = $this->data['form'];
    }

//    private $lessImportPaths;
//
//    public function lessImport($paths)
//    {
//        merge($this->lessImportPaths, l2a($paths));
//    }

    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $fields = $this->form->getFields();

        $this->form->widget($this);

        foreach ($fields as $field) {
            if ($field->visible) {
                $v->assign('field', [
                    'INSTANCE' => $field->instance,
                    'LABEL'    => $field->label,
                    'CLASS'    => $field->class
                ]);

                if ($field->asterisk) {
                    $v->assign('field/asterisk');
                }

                $controls = $field->getControls();

                foreach ($controls as $control) {
                    if ($control->visible) {
                        $v->assign('field/control', [
                            'CLASS'   => $control->class,
                            'CONTENT' => $control->view()
                        ]);
                    }
                }
            }
        }

        if ($this->form->settings('layout/labels')) {
            $v->assign('labels');
        }

//        if ($lessImportPaths = $this->form->settings('layout/less_import_paths')) {
//            $this->lessImport($lessImportPaths);
//        }

//        $this->css('|' . jmd5($this->lessImportPaths))->import($this->lessImportPaths);

        return $v;
    }
}
