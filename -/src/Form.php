<?php namespace std\ui\dataform;

class Form
{
    public static $instances = [];

    /**
     * @return \std\ui\dataform\Form
     */
    public static function getInstance($instance, $settings)
    {
        if (!isset(static::$instances[$instance])) {
            static::$instances[$instance] = new self($instance, $settings);
        }

        return static::$instances[$instance];
    }

    public static function resetInstance($instance)
    {
        if (isset(static::$instances[$instance])) {
            unset(static::$instances[$instance]);
        }
    }

    /**
     * @var \std\ui\dataform\controllers\Data
     */
    public $dataController;

    /**
     * @var \std\ui\dataform\controllers\Form
     */
    public $formController;

    public $instance;

    public $dataInstance;

    private $settings;

    private $data;

    public function __construct($instance, $settings = null)
    {
        $this->instance = $instance;

        $this->dataController = appc('\std\ui\dataform data|' . $instance, $settings);
        $this->formController = appc('\std\ui\dataform form|' . $instance, ['form' => $this]);

        $this->settings = $this->dataController->d('|' . $this->instance);

        $this->aaDefaultData();

        $this->dataInstance = ap($this->settings, 'data_instance');
        $this->data[$this->dataInstance] = &$this->dataController->s(':|' . $this->dataInstance);

        $this->read();
    }

    private function aaDefaultData()
    {
        $dataInstances = ap($this->settings, 'data_instances') ?? [];

        foreach ($dataInstances as $dataInstance) {
            $instance = $dataInstance['instance'];
            $data = $dataInstance['default_data'];

            $this->data[$instance] = &$this->dataController->s(':|' . $instance, $data);
        }
    }

    public function reset($force = false)
    {
        $dataInstances = ap($this->settings, 'data_instances') ?? [];

        $defaultDataByInstance = [];
        foreach ($dataInstances as $dataInstance) {
            $defaultDataByInstance[$dataInstance['instance']] = $dataInstance['default_data'];
        }

        $fields = $this->getFields();

        foreach ($fields as $field) {
            $controls = $field->getControls();

            foreach ($controls as $control) {
                $resettable = $force || $control->settings('resettable');

                if ($resettable) {
                    $control->value(ap($defaultDataByInstance[$control->dataInstance], $control->dataPath));
                }
            }
        }
    }

    public function settings($path = false)
    {
        return ap($this->settings, $path);
    }

    public function data($dataInstance, $path = false, $value = null)
    {
        if (!isset($this->data[$dataInstance])) {
            $this->data[$dataInstance] = &$this->dataController->s(':|' . $dataInstance);
        }

        if (null === $value) {
            return ap($this->data[$dataInstance], $path);
        } else {
            ap($this->data[$dataInstance], $path, $value);
        }
    }

    public function read()
    {
        if ($readCall = $this->settings('calls/read')) {
            ra($this->data[$this->dataInstance], appc()->_call($readCall)->perform());
        }
    }

    public function write()
    {
        if ($writeCall = $this->settings('calls/write')) {
            $writeCall[1]['data'] = $this->data[$this->dataInstance];

            appc()->_call($writeCall)->perform();
        }
    }

    private $fields;

    /**
     * @return Field[]
     */
    public function getFields()
    {
        if (null === $this->fields) {
            $this->fields = [];

            $fieldsSettings = $this->settings('fields');

            foreach ($fieldsSettings as $name => $settings) {
                $this->fields[$name] = new Field($this, $name, $settings);
            }
        }

        return $this->fields;
    }

    public function getField($name)
    {
        $fields = $this->getFields();

        return $fields[$name] ?? null;
    }

    public function validate()
    {
        $valid = true;

        $fields = $this->getFields();

        foreach ($fields as $field) {
            $controls = $field->getControls();

            foreach ($controls as $control) {
                $valid = $valid && $control->validate();
            }
        }

        return $valid;
    }

//    public function lessImport($paths)
//    {
//        $this->formController->lessImport($paths);
//    }

    public function view()
    {
        return $this->formController->view();
    }

    /**
     * @var \Controller
     */
    private $widgetController;

    public function _w()
    {
        return $this->widgetController->_selector('|') . '|' . $this->formController->_nodeId();
    }

    public function widget(\ewma\Controllers\Controller $controller)
    {
        $this->widgetController = $controller;

        $this->formController->js('>control');
        $this->formController->widget(':' . $controller->_selector('|'), [
            '.payload' => [
                'x' => xj64_($this->instance)
            ],
            '.r'       => [
                'validate' => $this->formController->_p('>xhr:validate'),
                'update'   => $this->formController->_p('>xhr:update'),
                'submit'   => $this->formController->_p('>xhr:submit')
            ]
        ]);
    }

    public function reload()
    {
        $this->fields = null;

        if ($reloadCall = $this->settings('calls/reload')) {
            appc()->_call($reloadCall)->perform();
        } else {
            $this->formController->reload();
        }
    }

    public function submit()
    {
        $widgetController = $this->widgetController ?: $this->formController;

        $this->formController->widget(':' . $widgetController->_selector('|'), 'submit');
    }

    public function submitCall()
    {
        if ($submitCall = $this->settings('calls/submit')) {
            appc()->_call($submitCall)->perform();
        }
    }
}
