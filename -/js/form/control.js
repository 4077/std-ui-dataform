$.widget("std_ui_dataform.std_ui_dataform__control", $.ewma.node, {

    _create: function () {
        this._super("_create");

        this.w('form').registerControl(this);
    },

    isValid: function () {
        return true;
    },

    getValue: function () {
        return null;
    },

    error: function () {

    },

    success: function () {

    }
});
