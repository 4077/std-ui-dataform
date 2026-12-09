<?php namespace std\ui\dataform\controls\switcher\controllers;

class Main extends \std\ui\dataform\controls\controllers\Main
{
    public function view()
    {
        $v = $this->v('|');

        $buttons = $this->data('buttons') ?? [];
        $class = $this->data('class');
        $classes = $this->data('classes');

        $selectedValue = $this->value;

        $switcherButtons = [];

        foreach ($buttons as $index => $button) {
            $value = $button['value'] ?? $index;

            $switcherButtons[] = [
                'label' => $button['label'] ?? '',
                'value' => j64_($value),
                'class' => $button['class'] ?? '',
                'title' => $button['title'] ?? ''
            ];
        }

        $v->assign('CONTENT', $this->c('\std\ui\switcher~:view', [
            'path'    => $this->_p('>xhr:switch|'),
            'data'    => [
                'x' => $this->xhrData
            ],
            'value'   => j64_($selectedValue),
            'class'   => $class . ' switcher',
            'classes' => $classes,
            'buttons' => $switcherButtons
        ]));

        $this->css();

        return $v;
    }
}
