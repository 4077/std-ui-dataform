<?php namespace std\ui\dataform;

class Field
{
    public $form;

    public $name;

    public $settings;

    public function __construct(Form $form, $name, $settings)
    {
        $this->form = $form;
        $this->name = $name;
        $this->settings = $settings;

        $this->render();
    }

    public function settings($path = false)
    {
        return ap($this->settings, $path);
    }

    public $level;

    public $label;

    public $asterisk;

    public $class;

    public $visible;

    public $instance;

    private function render()
    {
        $this->level = $this->settings('level') ?? 1;
        $this->label = $this->settings('label');
        $this->asterisk = $this->settings('asterisk');
        $this->class = $this->renderClass();
        $this->visible = $this->checkRequirements();

        $this->instance = $this->form->dataInstance . '.' . $this->name;

        return $this;
    }

    private function renderClass()
    {
        $class = [];

        $this->settings('class') and $class[] = $this->settings['class'];

        $class[] = 'l' . $this->level;

        return implode(' ', $class);
    }

    public $controls;

    /**
     * @return Control[]
     */
    public function getControls()
    {
        if (null === $this->controls) {
            $this->controls = [];

            $controlsSettings = $this->settings('controls') ?? [];

            foreach ($controlsSettings as $number => $settings) {
                $this->controls[] = new Control($this, $number, $settings);
            }
        }

        return $this->controls;
    }

    /**
     * @param $number
     *
     * @return Control|null
     */
    public function getControl($number = 0)
    {
        $controls = $this->getControls();

        return $controls[$number] ?? null;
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

    public function controlsView()
    {
        $output = '';

        $controls = $this->getControls();

        foreach ($controls as $control) {
            if ($control->visible) {
                $output .= $control->view()->render();
            }
        }

        return $output;
    }
}
