// head {
var __nodeId__ = "std_ui_dataform_controls_input__main";
var __nodeNs__ = "std_ui_dataform_controls_input";
// }

(function (__nodeNs__, __nodeId__) {
    $.widget(__nodeNs__ + "." + __nodeId__, $.std_ui_dataform.std_ui_dataform__control, {
        options: {},

        __create: function () {
            var w = this;
            var o = w.options;
            var $w = w.element;

            w.bind();
        },

        $input: null,

        originalValue: null,

        value: null,

        dirty: false,

        bind: function () {
            var w = this;
            var o = w.options;
            var $w = w.element;

            w.$input = $("input, textarea", $w);

            w.originalValue = w.$input.val();

            var updateTimeout;

            var update = function (validate) {
                /*if (!w.w('form').submitting) {*/
                clearTimeout(updateTimeout);

                if (validate || w.originalValue != w.value) {
                    // w.$input.addClass("updating");

                    updateTimeout = setTimeout(function () {
                        w.r('update', {
                            value:    w.value,
                            validate: validate
                        });
                    }, 400);
                }
                /*}*/
            };

            w.$input.rebind("focus", function () {
                w.$input.removeClass("error success updating");
            });

            w.$input.rebind("keyup.${__nodeId__} cut.${__nodeId__} paste.${__nodeId__} blur.${ __nodeId__}", function (e) {
                w.value = $(this).val();

                var validate = false;
                var validationEnabled = o.validation && o.validation.enabled;

                if (validationEnabled) {
                    if (o.validation.on_events[e.type]) {
                        if (e.type === 'keyup') {
                            if (o.validation['keyup_mode'] === 'all') {
                                validate = true;
                            }

                            if (o.validation['keyup_mode'] === 'enter' && e.which === 13) {
                                validate = true;
                            }
                        } else {
                            validate = true;
                        }
                    }
                }

                if (o.updating.events[e.type]) {
                    if (e.type === 'keyup') {
                        if (o.updating['keyup_mode'] === 'all') {
                            update(validate);
                        }

                        if (validate || (o.updating['keyup_mode'] === 'enter' && e.which === 13)) {
                            if (!o.multiline || e.ctrlKey) {
                                update(validate);
                            }
                        }
                    } else {
                        update(validate);
                    }
                }

                e.stopPropagation();
            });
        },

        getValue: function () {
            return this.$input.val();
        },

        error: function () {
            this.$input.removeClass("updating").addClass("error");
        },

        success: function () {
            var w = this;

            w.$input.removeClass("error success updating").addClass("saved");

            setTimeout(function () {
                w.$input.removeClass("saved");
            }, 1000);

            w.originalValue = w.value;
        }
    });
})(__nodeNs__, __nodeId__);
