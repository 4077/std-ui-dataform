<?php namespace std\ui\dataform\controllers\form;

class Xhr extends \Controller
{
    public $allow = self::XHR;

    public function validate()
    {
        if ($formInstance = _xj64($this->data('x'))) {
            $form = \std\ui\dataform($formInstance);

            $rows = $this->data('controls');

            $formValid = true;
            $notValidControls = [];

            foreach ($rows as $row) {
                $value = $row['value'];
                $controlData = _xj64($row['x']);

                $field = $form->getField($controlData['field_name']);
                $control = $field->getControl($controlData['control_number']);

                $valid = $control->validate($value);

                if (!$valid) {
                    $formValid = false;
                    $notValidControls[] = md5($control->mainController->_nodeInstance());
                }
            }

            $response = [
                'valid'            => $formValid,
                'notValidControls' => $notValidControls
            ];

            $this->app->response->json($response);
        }
    }

    public function update()
    {
        if ($formInstance = _xj64($this->data('x'))) {
            $form = \std\ui\dataform($formInstance);

            $rows = $this->data('controls');

            $formValid = true;
            $notValidControls = [];

            foreach ($rows as $row) {
                $value = $row['value'];
                $controlData = _xj64($row['x']);

                $field = $form->getField($controlData['field_name']);
                $control = $field->getControl($controlData['control_number']);

                $valid = $control->validate($value);

                if ($valid) {
                    $control->value($value);
                } else {
                    $formValid = false;
                    $notValidControls[] = md5($control->fullDataPath);
                }
            }

            $response = [
                'valid'            => $formValid,
                'notValidControls' => $notValidControls
            ];

            $this->app->response->json($response);
        }
    }

    public function submit()
    {
        if ($formInstance = _xj64($this->data('x'))) {
            $form = \std\ui\dataform($formInstance);

            $form->submitCall();
        }
    }
}
