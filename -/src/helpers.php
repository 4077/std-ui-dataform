<?php namespace std\ui;

function dataform($instance = '', $settings = null)
{
    if (empty($instance)) {
        $instance = jmd5($settings);
    }

    $dataform = \std\ui\dataform\Form::getInstance($instance, $settings);

    return $dataform;
}
