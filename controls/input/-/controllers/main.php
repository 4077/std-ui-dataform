<?php namespace std\ui\dataform\controls\input\controllers;

class Main extends \std\ui\dataform\controls\controllers\Main
{
    public function view()
    {
        $v = $this->v('|');

        $value = $this->value;

        if ($this->data('format') == 'phone') {
            $value = substr($value, 1);
        }

        $multiline = $this->data('multiline');

        $attrs = $this->data['attrs'];

        if (!$multiline) {
            $attrs['value'] = $value;
        }

        remap($attrs, $this->data, 'placeholder, name');

        $tag = $multiline ? 'textarea' : 'input';

        $v->assign('CONTENT', $this->c('\std\ui tag:view:' . $tag, [
            'attrs'   => $attrs,
            'content' => $multiline ? $value : ''
        ]));

        if ($this->control->data('inputmask/enabled')) {
            $this->c('\plugins\inputmask~:bind', [
                'selector' => $this->_selector('|') . ' input',
                'options'  => [
                    'mask'        => $this->control->data('inputmask/mask'),
                    'definitions' => $this->control->data('inputmask/definitions')
                ]
            ]);
        }

        $this->css();

        $validation = [
            'enabled'    => false,
            'on_events'  => [
                'cut'   => false,
                'paste' => false,
                'blur'  => false,
                'keyup' => false,
            ],
            'keyup_mode' => 'all'
        ];

        ra($validation, $this->control->data('validation'));

        $this->widget(':|', [
            '.r'         => [
                'update' => $this->_p('>xhr:update|')
            ],
            'updating'   => $this->data('updating'),
            'multiline'  => $multiline,
            'validation' => $validation
        ]);

        return $v;
    }

    public function successResponse()
    {
        $this->widget(':|', 'success');
    }

    public function errorResponse()
    {
        $this->widget(':|', 'error');
    }

    public function validate($value = null)
    {
        $valid = true;

        if ($this->control->data('validation/enabled')) {
            $format = $this->control->data('format');

            if ($format == 'phone') {
                $value = \ss\support\Support::integerPhone($value ?? 0);

                if (strlen($value) < 11) {
                    $valid = false;
                }
            }
        }

        return $valid;
    }
}
