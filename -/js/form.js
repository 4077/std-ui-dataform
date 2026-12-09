// head {
var __nodeId__ = "std_ui_dataform__form";
var __nodeNs__ = "std_ui_dataform";
// }

(function (__nodeNs__, __nodeId__) {
    $.widget(__nodeNs__ + "." + __nodeId__, $.ewma.node, {

        options: {
            controls: {},
        },

        registerControl: function (control) {
            this.options.controls[control.options.nodeInstanceMd5] = control;
        },

        validate: function (success, error) {
            var w = this;

            var stub = function () {

            };

            success = success || stub;
            error = error || stub;

            var validateRequestData = {
                controls: []
            };

            for (var i in this.options.controls) {
                var control = this.options.controls[i];

                if (control.options.validation && control.options.validation.enabled) {
                    validateRequestData.controls.push({
                        x:     control.options['.payload'].x,
                        value: control.getValue()
                    });
                }
            }

            if (validateRequestData.controls.length) {
                this.r('validate', validateRequestData, false, function (response) {
                    var valid = true;

                    for (var i in response.notValidControls) {
                        var control = w.options.controls[response.notValidControls[i]];

                        control.error();

                        valid = false;
                    }

                    if (valid) {
                        success();
                    } else {
                        error();
                    }
                });
            } else {
                success();
            }
        },

        /*submitting: false,*/

        submit: function (success, error) {
            var w = this;

            var stub = function () {

            };

            success = success || function () {
                w.r('submit');

                /*w.submitting = true;

                w.r('submit', {}, false, function () {
                    w.submitting = false;
                });*/
            };

            error = error || stub;

            var updateRequestData = {
                controls: []
            };

            for (var i in this.options.controls) {
                var control = this.options.controls[i];

                if (control.options.updateOnSubmit) {
                    updateRequestData.controls.push({
                        x:     control.options['.payload'].x,
                        value: control.getValue()
                    });
                }
            }

            if (updateRequestData.controls.length) {
                this.r('update', updateRequestData, false, function (response) {
                    var valid = true;

                    for (var i in response.notValidControls) {
                        var control = w.options.controls[response.notValidControls[i]];

                        control.error();

                        valid = false;
                    }

                    if (valid) {
                        success();
                    } else {
                        error();
                    }
                });
            } else {
                success();
            }
        }
    });
})(__nodeNs__, __nodeId__);
