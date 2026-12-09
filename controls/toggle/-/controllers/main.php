<?php namespace std\ui\dataform\controls\toggle\controllers;

class Main extends \std\ui\dataform\controls\controllers\Main
{
    public function view()
    {
        $v = $this->v('|');

        $labels = $this->data('labels') ?? ['нет', 'да'];

        $value = $this->control->value();

        $buttonData = [
            'path'    => '>xhr:toggle|',
            'data'    => [
                'x' => $this->xhrData
            ],
            'attrs'   => $this->data('attrs'),
            'class'   => $this->data('class') . ' button ' . ($value ? 'enabled' : ''),
            'content' => $value ? $labels[1] : $labels[0]
        ];

        $v->assign('CONTENT', $this->c('\std\ui button:view', $buttonData));

        $this->css();

        return $v;
    }
}
