<?php namespace std\ui\dataform\controls\input\controllers\main;

class Xhr extends \std\ui\dataform\controls\controllers\main\Xhr
{
    public $allow = self::XHR;

    public function update()
    {
        $validate = $this->data('validate');
        $value = $this->data('value');

        $format = $this->control->data('format');

        if ($format == 'phone') {
            $value = \ss\support\Support::integerPhone($value ?? 0);
        }

        $valid = !$validate || $this->control->validate($value);

        if ($valid) {
            $this->control->update($value);

            if ($validate) {
                $this->control->mainController->successResponse();
            }
        } else {
            if ($validate) {
                $this->control->mainController->errorResponse();
            }
        }
    }

//        if (null === $value) {
//            $value = $this->value();
//        }
//
//        $valid = true;
//
//        if ($validation = $this->settings('validation') ?? false) {
//            if ($validation['enabled'] && $validation['rules']) {
//                $translator = new Translator('en_US', new MessageSelector());
//
//                $validator = (new ValidatorFactory($translator))->make(
//                    ['value' => $value],
//                    $validation['rules']
//                );
//
//                $valid = $validator->valid();
//            }
//        }
//
//        return $valid;
}
