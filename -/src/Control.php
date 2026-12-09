<?php namespace std\ui\dataform;

use Illuminate\Validation\Factory as ValidatorFactory;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Translation\MessageSelector;

class Control
{
    public $form;

    public $field;

    private $number;

    private $settings;

    private $data;

    public function __construct(Field $field, $number, $settings)
    {
        $this->form = $field->form;
        $this->field = $field;
        $this->number = $number;
        $this->settings = $settings;

        $this->data = ap($this->settings, 'data');

        $this->render();
    }

    public function settings($path = false)
    {
        return ap($this->settings, $path);
    }

    public function data($path = false)
    {
        return ap($this->data, $path);
    }

    public $dataPath;

    public $dataInstance;

    public $fullDataPath;

    public $label;

    public $class;

    public $visible;

    /**
     * @var \std\ui\dataform\controls\controllers\Main
     */
    public $mainController;

    private function render()
    {
        $this->dataPath = $this->settings('data_path');
        $this->dataInstance = $this->settings('data_instance') ?? $this->form->settings('data_instance');

        $this->fullDataPath = $this->dataInstance . ':' . $this->dataPath . '|' . $this->form->instance;

        $this->class = $this->renderClass();
        $this->visible = $this->checkRequirements();
        $this->mainController = $this->renderViewController();

        return $this;
    }

    private function renderClass()
    {
        $class = [];

        $this->settings('class') and $class[] = $this->settings['class'];

        return implode(' ', $class);
    }

    private function renderViewController()
    {
        $viewControllerInstance = $this->dataInstance . ':' . $this->dataPath;
        $viewControllerPath = '\std\ui\dataform\controls\\' . $this->settings('name') . '~|' . $viewControllerInstance;

        /**
         * @var $viewController \std\ui\dataform\controls\controllers\Main
         */
        $viewController = appc($viewControllerPath, $this->data());

        $viewController->xhrData = xj64_([
                                             'form_instance'     => $this->form->instance,
                                             'field_name'        => $this->field->name,
                                             'control_number'    => $this->number,
                                             'node_instance_md5' => md5($this->fullDataPath),
                                         ]);

        $viewController->value = $this->value();
        $viewController->control = $this;

        return $viewController;
    }

    private function checkRequirements()
    {
        if ($requirements = $this->settings('require')) {
            $pass = true;

            foreach ($requirements as $requirement) {
                if (is_string($requirement)) {
                    $pass = $pass && appc($requirement, $this->settings);
                } else {
                    $dataInstance = $requirement['data_instance'] ?? $this->form->dataInstance;
                    $dataPath = $requirement['data_path'];

                    $operandA = $this->form->data($dataInstance, $dataPath);
//                    $operandA = ap($this->settings, $requirement['path']);
                    $operandB = $requirement['value'];
                    $operator = $requirement['operator'];

                    if ($operator == '==') {
                        $pass = $pass && $operandA == $operandB;
                    }

                    // ...
                }
            }

            return $pass;
        }

        return true;
    }

    public function value($value = null)
    {
        if (null === $value) {
            return $this->form->data($this->dataInstance, $this->dataPath);
        } else {
            $this->form->data($this->dataInstance, $this->dataPath, $value);
        }
    }

    public function update($value)
    {
        if ($this->validate($value)) {
            $this->value($value);

            $this->onUpdate();

            $this->mainController->successResponse();
        } else {
            $this->mainController->errorResponse();
        }
    }

    public function validate($value = null)
    {
        if (null === $value) {
            $value = $this->form->data($this->dataInstance, $this->dataPath);
        }

        if ($this->settings('data/validation/enabled')) {
            if ($validatorCall = $this->settings('data/validation/validator_call')) {
                return appc()->_call($validatorCall)->ra(['value' => $value])->perform();
            } else {
                return $this->mainController->validate($value);
            }
        } else {
            return true;
        }
    }

    private function onUpdate()
    {
        $onUpdate = $this->settings('on_update');

        $writeOnUpdate = $onUpdate['write'];
        if (null === $writeOnUpdate) {
            $writeOnUpdate = $this->form->settings('auto_rw');
        }

        if ($writeOnUpdate) {
            $this->form->write();
        }

        if ($onUpdate['reload']['enabled']) {
            $reloadMode = $onUpdate['reload']['mode'];

            if ($reloadMode == 'control') {
                $this->reload(); // todo перезагружает с данными до изменения
            }

            if ($reloadMode == 'form') {
                $this->form->reload();
            }
        }
    }

    public function reload()
    {
        return $this->mainController->reload();
    }

    public function view()
    {
        return $this->mainController->view();
    }
}
